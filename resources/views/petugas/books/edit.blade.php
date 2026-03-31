@extends('petugas.layouts.app')

@section('content')

<h1 class="title">Edit Buku</h1>

<div class="card-form">

<form action="{{ route('petugas.books.update', $book->id) }}" method="POST">
@csrf
@method('PUT')

<div class="form-grid">

    <div class="form-group">
        <label>Judul Buku</label>
        <input type="text" name="judul" value="{{ $book->judul }}" required>
    </div>

    <div class="form-group">
        <label>Kategori</label>
        <select name="category_id">
            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    {{ $book->category_id == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label>Penulis</label>
        <input type="text" name="penulis" value="{{ $book->penulis }}">
    </div>

    <div class="form-group">
        <label>Penerbit</label>
        <input type="text" name="penerbit" value="{{ $book->penerbit }}">
    </div>

    <div class="form-group">
        <label>Stok</label>
        <input type="number" name="stok" value="{{ $book->stok }}">
    </div>

    <div class="form-group">
        <label>Tahun Terbit</label>
        <input type="number" name="tahun_terbit" value="{{ $book->tahun_terbit ?? '' }}">
    </div>

</div>

<div class="form-action">
    <a href="{{ route('petugas.books.index') }}" class="btn-secondary">Kembali</a>

    <button type="submit" class="btn-primary">
        Update Buku
    </button>
</div>

</form>

</div>

@endsection