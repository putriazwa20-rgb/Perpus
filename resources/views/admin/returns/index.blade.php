@extends('admin.layouts.app')

@section('content')
<h1>Data Pengembalian</h1>

<form method="GET" action="{{ route('admin.returns.index') }}" class="mb-3">
    <div style="display:flex; gap:10px; align-items:end">
        <div>
            <label>Dari Tanggal</label>
            <input type="date" name="from" value="{{ request('from') }}">
        </div>

        <div>
            <label>Sampai Tanggal</label>
            <input type="date" name="to" value="{{ request('to') }}">
        </div>

        <button type="submit" class="btn btn-primary">
            Filter
        </button>

        <a href="{{ route('admin.returns.index') }}" class="btn btn-secondary">
            Reset
        </a>

        <a href="{{ route('admin.returns.pdf', request()->all()) }}"
           class="btn btn-danger">
            Cetak PDF
        </a>
    </div>
</form>


<div class="card">
    <table class="dashboard-table">
    <thead>
        <tr>
            <th>No</th>
            <th>User</th>
            <th>Buku</th>
            <th>Kategori</th>
            <th>Tanggal Pinjam</th>
            <th>Tanggal Kembali</th>
            <th>Status</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($returns as $return)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $return->user->name }}</td>
            <td>{{ $return->book->judul }}</td>
            <td>{{ $return->book->category->name ?? '-' }}</td>
            <td>{{ $return->tanggal_pinjam }}</td>
            <td>{{ \Carbon\Carbon::parse($return->tanggal_kembali)->format('d-m-Y') }}</td>
               <td>
        <span class="badge badge-success">Dikembalikan</span>
    </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" style="text-align:center;">
                Belum ada pengembalian
            </td>
        </tr>
        @endforelse
    </tbody>
</table>

@endsection
