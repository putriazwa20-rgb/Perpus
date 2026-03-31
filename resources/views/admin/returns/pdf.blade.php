<!DOCTYPE html>
<html>
<head>
    <title>Laporan Pengembalian</title>
    <style>
        table { width:100%; border-collapse: collapse; }
        th, td { border:1px solid #000; padding:6px; }
    </style>
</head>
<body>

<h3>Laporan Pengembalian Buku</h3>

@if(request('from') || request('to'))
<p>
    Periode:
    {{ request('from') ?? '-' }}
    s/d
    {{ request('to') ?? '-' }}
</p>
@endif

<table width="100%" border="1" cellspacing="0" cellpadding="6">
    <thead>
        <tr>
            <th>No</th>
            <th>User</th>
            <th>Buku</th>
            <th>Kategori</th>
            <th>Tanggal Pinjam</th>
            <th>Tanggal Kembali</th>
        </tr>
    </thead>
    <tbody>
        @forelse($returns as $r)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $r->user->name }}</td>
            <td>{{ $r->book->judul }}</td>
            <td>{{ $r->book->category->name ?? '-' }}</td>
            <td>{{ \Carbon\Carbon::parse($r->tanggal_pinjam)->format('d-m-Y') }}</td>
            <td>{{ \Carbon\Carbon::parse($r->tanggal_kembali)->format('d-m-Y') }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="5" align="center">
                Tidak ada data
            </td>
        </tr>
        @endforelse
    </tbody>
</table>


</body>
</html>
