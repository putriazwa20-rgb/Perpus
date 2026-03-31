@extends('admin.layouts.app')

@section('content')
<h1>Data Peminjaman</h1>

<div style="
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 4px 15px rgba(0,0,0,0.08);
    overflow-x:auto;
">
    <table class="dashboard-table">
        <thead>
<tr>
    <th style="padding:12px;">No</th>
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
            <tr style="text-align:center;border-bottom:1px solid #eee;">
                <td style="padding:12px 8px;">{{ $loop->iteration }}</td>
                <td style="padding:12px 8px;">{{ $loan->user->name }}</td>
                <td style="padding:12px 8px;">{{ $loan->user->email }}</td>
                <td style="padding:12px 8px;">{{ $loan->book->judul }}</td>
                <td style="padding:12px 8px;">{{ $loan->book->category->name ?? '-' }}</td>
                <td style="padding:12px 8px;">{{ \Carbon\Carbon::parse($loan->tanggal_pinjam)->format('d-m-Y') }}</td>
                <td style="padding:12px 8px;">{{ \Carbon\Carbon::parse($loan->due_date)->format('d-m-Y') }}</td>
                {{-- STATUS --}}
                <td style="padding:12px 8px;">
                    @if($loan->status == 'menunggu')
                        <span class="badge-warning">Menunggu Konfirmasi</span>

                    @elseif($loan->status == 'dipinjam')
                        <span class="badge-primary">Dipinjam</span>

                    @elseif($loan->status == 'menunggu_pengembalian')
                        <span class="badge-warning">Menunggu Pengembalian</span>

                    @elseif($loan->status == 'ditolak')
                        <span class="badge-danger">Ditolak</span>

                    @elseif($loan->status == 'selesai')
                        <span class="badge-success">Selesai</span>
                    @endif
                </td>

                <td>
    <div style="display:flex;gap:8px;justify-content:center;">
        
        @if(in_array($loan->status, ['menunggu','menunggu_pengembalian']))

            <form action="{{ route('admin.approve',$loan->id) }}" method="POST">
                @csrf
                @method('PUT')
                <button style="
                    background:#28a745;
                    color:white;
                    border:none;
                    padding:6px 12px;
                    border-radius:6px;
                    cursor:pointer;
                ">
                    Setujui
                </button>
            </form>

            <form action="{{ route('admin.reject',$loan->id) }}" method="POST">
                @csrf
                @method('PUT')
                <button style="
                    background:#dc3545;
                    color:white;
                    border:none;
                    padding:6px 12px;
                    border-radius:6px;
                    cursor:pointer;
                ">
                    Tolak
                </button>
            </form>

        @else
            <span style="color:#999;">-</span>
        @endif

    </div>
</td>
        @empty
            <tr>
                <td colspan="9" style="text-align:center;">
                    Belum ada data peminjaman
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection