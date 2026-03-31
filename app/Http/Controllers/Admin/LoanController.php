<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Loan;
use App\Models\User;
use App\Models\Book;
use App\Models\Category;
use Barryvdh\DomPDF\Facade\Pdf;

class LoanController extends Controller
{
    public function index()
{
    $loans = Loan::with(['book.category', 'user'])->get();
    return view('admin.loans.index', compact('loans'));
}

public function create()
{
    $users = User::all();

    // HANYA buku yang TIDAK sedang dipinjam
    $books = Book::whereDoesntHave('loans', function ($q) {
        $q->where('status', 'dipinjam');
    })->get();

    $categories = Category::all();

    return view('admin.loans.create', compact('users', 'books', 'categories'));
}

public function store(Request $request)
{
    $request->validate([
        'user_id' => 'required',
        'book_id' => 'required',
        'category_id' => 'required',
        'due_date' => 'required|date',
    ]);

    // CEK apakah buku masih dipinjam
    $exists = Loan::where('book_id', $request->book_id)
        ->where('status', 'menunggu')
        ->exists();

    if ($exists) {
        return back()->with('error', 'Buku sedang dipinjam!');
    }

    Loan::create([
        'user_id' => $request->user_id,
        'book_id' => $request->book_id,
        'category_id' => $request->category_id,
        'tanggal_pinjam' => now(),
        'due_date' => $request->due_date,
        'status' => 'menunggu'
    ]);

    return redirect()->route('admin.loans.index')
        ->with('success', 'Buku berhasil dipinjam');
}

public function updateStatus($id)
{
    $loan = Loan::findOrFail($id);
    $loan->update([
    'status' => 'selesai',
    'tanggal_kembali' => now()
]);

    return back()->with('success', 'Buku dikembalikan');
}

public function returns(Request $request)
{
    $query = Loan::with(['user', 'book'])
        ->where('status', 'selesai');

    if ($request->filled('from')) {
        $query->whereDate('tanggal_kembali', '>=', $request->from);
    }

    if ($request->filled('to')) {
        $query->whereDate('tanggal_kembali', '<=', $request->to);
    }

    $returns = $query->orderBy('tanggal_kembali', 'desc')->get();

    return view('admin.returns.index', compact('returns'));
}

public function returnsPdf(Request $request)
{
    $query = Loan::with(['user', 'book.category'])
        ->where('status', 'selesai');

    // FILTER TANGGAL
    if ($request->filled('from')) {
        $query->whereDate('tanggal_kembali', '>=', $request->from);
    }

    if ($request->filled('to')) {
        $query->whereDate('tanggal_kembali', '<=', $request->to);
    }

    $returns = $query
        ->orderBy('tanggal_kembali', 'desc')
        ->get();

    $pdf = Pdf::loadView(
        'admin.returns.pdf',
        compact('returns')
    );

    return $pdf->download('laporan-pengembalian.pdf');
}

public function approve($id)
{
    $loan = Loan::findOrFail($id);

    // Jika konfirmasi peminjaman
    if($loan->status == 'menunggu'){

        // Kurangi stok
        $loan->book->decrement('stok');

        $loan->update([
            'status' => 'dipinjam'
        ]);
    }

    // Jika konfirmasi pengembalian
    elseif($loan->status == 'menunggu_pengembalian'){

        // Kembalikan stok
        $loan->book->increment('stok');

        $loan->update([
            'status' => 'selesai',
            'tanggal_kembali' => now()
        ]);
    }

    return back()->with('success','Berhasil dikonfirmasi');
}

public function reject($id)
{
    $loan = Loan::findOrFail($id);

    // Jika tolak peminjaman
    if($loan->status == 'menunggu'){
        $loan->update([
            'status' => 'ditolak'
        ]);
    }

    // Jika tolak pengembalian
    elseif($loan->status == 'menunggu_pengembalian'){
        $loan->update([
            'status' => 'ditolak'
        ]);
    }

    return back()->with('success','Pengajuan ditolak');
}

public function setujuiPengembalian($id)
{
    $loan = Loan::findOrFail($id);

    $loan->update([
        'status' => 'selesai',
        'tanggal_kembali' => now()
    ]);

    return back();
}

public function tolakPengembalian($id)
{
    $loan = Loan::findOrFail($id);

    $loan->update([
        'status' => 'dipinjam'
    ]);

    return back();
}

public function adminIndex()
{
    $loans = Loan::with('user','book')->latest()->get();
    return view('admin.loans.index', compact('loans'));
}

}
