@extends('admin.layouts.app')

@section('content')
<div class="form-wrapper">
    <div class="form-card">

        <h2 class="form-title">
            ➕ Tambah Kategori
        </h2>

        <form action="{{ route('admin.categories.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Nama Kategori</label>
                <input 
                    type="text" 
                    name="name" 
                    placeholder="Contoh: Fiksi"
                    required
                >
            </div>

            <div class="form-actions">
                <a href="{{ route('admin.categories.index') }}" class="btn-back">
                    ← Kembali
                </a>

                <button type="submit" class="btn-submit">
                    💾 Simpan
                </button>
            </div>

        </form>
    </div>
</div>
@endsection
