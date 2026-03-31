@extends('petugas.layouts.app')

@section('content')

<h1 style="margin-bottom:20px;">Data Pengembalian</h1>

{{-- FILTER DI LUAR --}}
<form method="GET" class="filter-bar">

<div class="filter-item">
<label>Dari Tanggal</label>
<input type="date" name="from">
</div>

<div class="filter-item">
<label>Sampai Tanggal</label>
<input type="date" name="to">
</div>

<button class="btn-primary">Filter</button>

<a href="{{ route('petugas.pengembalian.index') }}" class="btn-secondary">
Reset
</a>

<a href="{{ route('petugas.pengembalian.pdf', request()->all()) }}" class="btn-danger">
Cetak PDF
</a>


</form>

{{-- CARD --}}
<div class="card-peminjaman">

<table class="table-peminjaman">

<thead>
<tr>
    <th>No</th>
    <th>User</th>
    <th>Buku</th>
    <th>Kategori</th>
    <th>Tgl Pinjam</th>
    <th>Tgl Kembali</th>
    <th>Status</th>
</tr>
</thead>

<tbody>

@forelse ($returns as $loan)
<tr>

<td>{{ $loop->iteration }}</td>

<td>{{ $loan->user->name }}</td>

<td>{{ $loan->book->judul }}</td>

<td>{{ $loan->book->category->name ?? '-' }}</td>

<td>{{ $loan->tanggal_pinjam }}</td>

<td>{{ $loan->tanggal_kembali ?? '-' }}</td>

<td>
<span class="badge success">Dikembalikan</span>
</td>

</tr>

@empty
<tr>
<td colspan="7" style="text-align:center;">
Belum ada pengembalian
</td>
</tr>
@endforelse

</tbody>

</table>

</div>

@endsection