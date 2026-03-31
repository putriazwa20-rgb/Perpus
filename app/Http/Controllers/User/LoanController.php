<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Loan;
use App\Models\Book;
use App\Models\Category;

class LoanController extends Controller
{
    public function store(Request $request, Book $book)
{
    $request->validate([
        'no_telepon' => 'required',
        'durasi' => 'required|integer'
    ]);

    Loan::create([
        'user_id' => auth()->id(),
        'book_id' => $book->id,
        'no_telepon' => $request->no_telepon,
        'tanggal_pinjam' => now(),
        'jatuh_tempo' => now()->addDays((int) $request->durasi),
        'status' => 'menunggu',
    ]);

    return redirect()->route('user.dashboard')
                     ->with('success', 'Buku berhasil dipinjam!');
}

    // 📌 Riwayat Peminjaman (yang masih dipinjam)
    public function index()
{
    $loans = Loan::where('user_id', auth()->id())
                ->latest()
                ->get();

    $adaDipinjam = $loans->where('status', 'dipinjam')->count();

    return view('user.riwayat_peminjaman', compact('loans', 'adaDipinjam'));
}
    

   public function kembalikan($id)
{
    $loan = Loan::findOrFail($id);

    $loan->update([
        'status' => 'menunggu_pengembalian',
        'tanggal_kembali' => now()
    ]);

    return redirect()->route('user.riwayat_peminjaman');
}
    // 📌 Riwayat Pengembalian
    public function riwayatPengembalian()
{
    $loans = Loan::where('user_id', auth()->id())
        ->where('status', 'selesai')
        ->get();

    return view('user.riwayat_pengembalian', compact('loans'));
}

public function create(Book $book)
{
    
    // cek apakah buku sedang dipinjam
    $cek = Loan::where('book_id', $book->id)
                ->where('status', 'Dipinjam')
                ->exists();

    if ($cek) {
        return back()->with('error', 'Buku sedang dipinjam!');
    }

    return view('user.pinjam', compact('book'));
}

public function riwayat()
{
    $loans = Loan::where('user_id', auth()->id())->latest()->get();

    return view('user.riwayat_peminjaman', compact('loans'));
}

public function cetak($id)
{
    $loan = Loan::with('book', 'user')->findOrFail($id);

    return view('user.cetak', compact('loan'));
}
}