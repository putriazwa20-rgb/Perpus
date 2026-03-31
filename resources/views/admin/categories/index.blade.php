@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between mb-3">
        <h1 class="text-brown">📂 Data Kategori</h1>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-brown">
            + Tambah Kategori
        </a>
    </div>

    <div class="card shadow card-brown">
        <div class="card-body">
            <table class="dashboard-table">
                <thead class="table-light">
                    <tr>
                        <th width="10%">No</th>
                        <th>Nama Kategori</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
    @forelse ($categories as $category)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $category->name }}</td>
            <td>
                <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST">
                    @csrf
                    @method('DELETE')

                    <button onclick="return confirm('Yakin hapus kategori?')"
                        style="
                        background:#ef4444;
                        color:white;
                        border:none;
                        padding:6px 12px;
                        border-radius:6px;
                        cursor:pointer;
                    ">
                        Hapus
                    </button>
                </form>
            </td>
        </tr>

    @empty
        <tr>
            <td colspan="3" class="text-center">
                Belum ada kategori
            </td>
        </tr>
    @endforelse
</tbody>
            </table>
        </div>
    </div>

</div>
@endsection
