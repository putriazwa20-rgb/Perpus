<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
{
    Category::create([
        'name' => $request->name
    ]);

    return redirect()->route('admin.categories.index')
        ->with('success', 'Kategori berhasil ditambahkan');
        dd($request->all());

}

public function destroy($id)
{
    $category = Category::findOrFail($id);

    // CEK apakah masih dipakai buku
    if ($category->books()->count() > 0) {
        return back()->with('error', 'Kategori masih digunakan oleh buku!');
    }

    $category->delete();

    return back()->with('success', 'Kategori berhasil dihapus');
}

}
