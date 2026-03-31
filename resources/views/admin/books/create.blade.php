@extends('admin.layouts.app')

@section('content')
<div class="card">
    <h3>➕ Tambah Buku</h3>

    <form action="/admin/books" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label>Cover Buku</label>
            <input type="file" name="cover">
        </div>

        <div class="form-group">
            <label>Judul</label>
            <input type="text" name="judul">
        </div>

        <div class="form-group">
            <label>Penulis</label>
            <input type="text" name="penulis">
        </div>

        <div class="form-group">
            <label>Penerbit</label>
            <input type="text" name="penerbit">
        </div>

        <div class="form-group">
            <label>Kategori</label>
            <select name="category_id" required>
            <option value="">-- Pilih Kategori --</option>
            @foreach ($categories as $cat)
            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
            @endforeach
            </select>
        </div>

        <div class="form-group">
        <label>Stok</label>
        <input type="number" name="stok" class="form-control" required>
        </div>

        <div class="form-group">
        <label>Tahun Terbit</label>
        <input type="number" name="tahun_terbit" value="{{ $book->tahun_terbit ?? '' }}">
        </div>

        <button class="btn-brown">💾 Simpan Buku</button>
    </form>
</div>
@endsection
