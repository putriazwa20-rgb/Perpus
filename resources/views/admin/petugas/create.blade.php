@extends('admin.layouts.app')

@section('content')
<div class="card">
    <h3>➕ Tambah Petugas</h3>

    <form action="{{ route('admin.petugas.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Nama Petugas</label>
            <input type="text" name="name" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>

        <button class="btn-brown">💾 Simpan Petugas</button>
    </form>
</div>
@endsection