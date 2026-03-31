@extends('petugas.layouts.app')

@section('content')

<h1 style="margin-bottom:20px;">Data Buku</h1>

<div class="card-peminjaman">

<table class="table-peminjaman">

<thead>
<tr>
    <th>No</th>
    <th>Judul</th>
    <th>Kategori</th>
    <th>Penulis</th>
    <th>Penerbit</th>
    <th>Stok</th>
    <th>Tahun Terbit</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>

@forelse ($books as $book)
<tr>

<td>{{ $loop->iteration }}</td>

<td>{{ $book->judul }}</td>

<td>{{ $book->category->name ?? '-' }}</td>

<td>{{ $book->penulis }}</td>

<td>{{ $book->penerbit }}</td>

<td>
    <span style="font-weight:600;">
        {{ $book->stok }}
    </span>
</td>

<td>{{ $book->tahun_terbit ?? '-' }}</td>

<td>
    <div style="display:flex; gap:8px;">

        {{-- EDIT --}}
        <a href="{{ route('petugas.books.edit', $book->id) }}"
           style="
           background:#3b82f6;
           color:white;
           padding:6px 12px;
           border-radius:6px;
           text-decoration:none;
        ">
            Edit
        </a>

        {{-- HAPUS --}}
        <form action="{{ route('petugas.books.destroy', $book->id) }}" method="POST">
            @csrf
            @method('DELETE')

            <button onclick="return confirm('Yakin hapus buku?')"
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

    </div>
</td>

</tr>

@empty
<tr>
<td colspan="7" style="text-align:center;">
Belum ada data buku
</td>
</tr>
@endforelse

</tbody>

</table>

</div>

@endsection