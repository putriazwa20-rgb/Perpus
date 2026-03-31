<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Book;
use Illuminate\Http\Request;

class UserReviewController extends Controller
{
    public function create($id)
    {
        $book = Book::findOrFail($id);
        return view('user.ulasan', compact('book'));
    }

    public function store(Request $request)
    {
        Review::create([
            'user_id' => auth()->id(),
            'book_id' => $request->book_id,
            'rating' => $request->rating,
            'ulasan' => $request->ulasan,
        ]);

        return back()->with('success', 'Ulasan berhasil ditambahkan!');

    }
}
