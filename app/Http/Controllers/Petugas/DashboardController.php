<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Loan;
use App\Models\ReturnModel;
use Barryvdh\DomPDF\Facade\Pdf;

class DashboardController extends Controller
{
    public function index()
    {
        return view('petugas.dashboard');
    }

    public function peminjaman()
    {
        $loans = Loan::with(['user','book.category'])->get();

        return view('petugas.peminjaman.index', compact('loans'));
    }

    public function approve($id)
{
    $loan = Loan::findOrFail($id);

    if($loan->status == 'menunggu'){
        $loan->status = 'dipinjam';
    }elseif($loan->status == 'menunggu_pengembalian'){
        $loan->status = 'selesai';
    }

    $loan->save();

    return back()->with('success','Status berhasil diperbarui');
}

public function reject($id)
{
    $loan = Loan::findOrFail($id);
    $loan->status = 'ditolak';
    $loan->save();

    return back()->with('success','Peminjaman ditolak');
}

public function returns()
{
    $returns = \App\Models\Loan::with(['user','book.category'])
                ->where('status','selesai') 
                ->get();

    return view('petugas.pengembalian.index', compact('returns'));
}

public function returnsPdf(Request $request)
{
    $query = Loan::with(['user','book.category'])
                ->where('status','selesai'); // sesuaikan status kamu

    if($request->from){
        $query->whereDate('tanggal_pinjam','>=',$request->from);
    }

    if($request->to){
        $query->whereDate('tanggal_pinjam','<=',$request->to);
    }

    $returns = $query->get();

    $pdf = Pdf::loadView('petugas.pengembalian.pdf', compact('returns'));

    return $pdf->download('laporan-pengembalian.pdf');
}

}