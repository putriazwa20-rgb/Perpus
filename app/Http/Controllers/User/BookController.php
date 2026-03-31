<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller
{
    public function search(Request $request)
{
    $keyword = $request->search;

    $books = Book::where('judul', 'like', "%$keyword%")
        ->orWhere('penulis', 'like', "%$keyword%")
        ->orWhereHas('category', function ($query) use ($keyword) {
            $query->where('name', 'like', "%$keyword%");
        })
        ->get();

    return view('user.dashboard', compact('books'));
}
}
