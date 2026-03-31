<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use App\Models\ReturnModel;
use Illuminate\Http\Request;

class ReturnController extends Controller
{
    public function index()
{
    $returns = ReturnModel::with(['loan.user', 'loan.book.category'])
                ->get();

    return view('admin.returns.index', compact('returns'));
}

    public function kembalikan($id)
    {
        $loan = Loan::findOrFail($id);

        ReturnModel::create([
            'loan_id' => $loan->id,
            'tanggal_kembali' => now(),
        ]);

        $loan->update([
            'status' => 'dikembalikan'
        ]);

        return back()->with('success','Buku berhasil dikembalikan');
    }
}