<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use Illuminate\Support\Facades\Auth;

class UserDashboardController extends Controller
{
    public function index()
    {
        if(auth()->user()->role != 'user'){
        abort(403);
        }
        $books = Book::with(['category', 'loans'])->get();

        foreach ($books as $book) {
    $book->boleh_ulasan = $book->loans->contains(function($loan){
        return $loan->user_id == auth()->id() 
            && $loan->status == 'dikembalikan';
    });
        return view('user.dashboard', compact('books'));
    }
}
}