<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index()
{
    $books = Book::with('category')->get();
    return view('admin.books.index', compact('books'));
}

    public function create()
    {
        $categories = Category::all();
        return view('admin.books.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'       => 'required',
            'penulis'     => 'required',
            'penerbit'    => 'required',
            'category_id' => 'required',
            'tahun_terbit' => 'nullable|numeric',
            'cover'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // upload cover
        if ($request->hasFile('cover')) {
            $namaFile = time().'.'.$request->cover->extension();
            $request->cover->move(public_path('covers'), $namaFile);
            $coverPath = 'covers/' . $namaFile;
        } else {
            $namaFile = null;
        }

        Book::create([
            'judul'       => $request->judul,
            'penulis'     => $request->penulis,
            'penerbit'    => $request->penerbit,
            'category_id' => $request->category_id,
            'cover'       => $coverPath,
            'tahun_terbit'=> $request->tahun_terbit,
            'stok'        => $request->stok,
        ]);

        return redirect()
            ->route('admin.books.index')
            ->with('success', 'Buku berhasil ditambahkan');
    }

public function update(Request $request, $id)
{
    $book = Book::findOrFail($id);
            
            $book->update([
                'judul' => $request->judul,
                'penulis' => $request->penulis,
                'penerbit' => $request->penerbit,
                'category_id' => $request->category_id,
                'tahun_terbit' => $request->tahun_terbit,
                'stok' => $request->stok,
            ]);

            // HANDLE COVER
    if ($request->hasFile('cover')) {
        $file = $request->file('cover');
        $filename = time() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('covers', $filename, 'public');
        $coverPath = 'covers/' . $filename;
        
        $book->update([
            'cover' => $coverPath
        ]);
        } else {
            $path = null;
            }

    return redirect()->route('admin.books.index')
        ->with('success', 'Buku berhasil diupdate');
}



public function edit($id)
{
    $book = Book::findOrFail($id);
    $categories = Category::all();

    return view('admin.books.edit', compact('book', 'categories'));
}


public function destroy(Book $book)
{
    if ($book->cover && file_exists(public_path('covers/'.$book->cover))) {
        unlink(public_path('covers/'.$book->cover));
    }

    $book->delete();

    return redirect()
    ->route('admin.books.index')
    ->with('success', 'Buku berhasil dihapus');
}


}