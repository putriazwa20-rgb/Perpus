@extends('petugas.layouts.app')

@section('content')

<h1 style="margin-bottom:20px;">Data Peminjaman</h1>

<div class="card-peminjaman">

<table class="table-peminjaman">

<thead>
<tr>
    <th>No</th>
    <th>User</th>
    <th>Email</th>
    <th>Buku</th>
    <th>Kategori</th>
    <th>Tgl Pinjam</th>
    <th>Jatuh Tempo</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>
@forelse ($loans as $loan)
<tr>

<td>{{ $loop->iteration }}</td>
<td>{{ $loan->user->name }}</td>
<td>{{ $loan->user->email }}</td>
<td>{{ $loan->book->judul }}</td>
<td>{{ $loan->book->category->name ?? '-' }}</td>

<td>{{ \Carbon\Carbon::parse($loan->tanggal_pinjam)->format('d-m-Y') }}</td>
<td>{{ \Carbon\Carbon::parse($loan->due_date)->format('d-m-Y') }}</td>

<td>
@if($loan->status == 'menunggu')
<span class="badge warning">Menunggu</span>

@elseif($loan->status == 'dipinjam')
<span class="badge primary">Dipinjam</span>

@elseif($loan->status == 'menunggu_pengembalian')
<span class="badge warning">Menunggu Pengembalian</span>

@elseif($loan->status == 'ditolak')
<span class="badge danger">Ditolak</span>

@elseif($loan->status == 'selesai')
<span class="badge success">Selesai</span>
@endif
</td>

<td>
-
</td>

</tr>
@empty
<tr>
<td colspan="9" style="text-align:center;">Belum ada data peminjaman</td>
</tr>
@endforelse
</tbody>

</table>

</div>

@endsection