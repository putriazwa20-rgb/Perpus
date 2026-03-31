<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::with('category')->get();

        return view('petugas.books.index', compact('books'));
    }

    public function edit($id)
    {
        $book = Book::findOrFail($id);
        $categories = Category::all();

        return view('petugas.books.edit', compact('book','categories'));
    }

    public function update(Request $request, $id)
    {
        $book = Book::findOrFail($id);

        $book->update($request->all());

        return redirect()->route('petugas.books.index')
            ->with('success','Buku berhasil diupdate');
    }

    public function destroy($id)
    {
        Book::findOrFail($id)->delete();

        return back()->with('success','Buku berhasil dihapus');
    }
}