<h3>Laporan Pengembalian Buku</h3>

<table border="1" cellspacing="0" cellpadding="5" width="100%">
    <thead>
        <tr>
            <th>No</th>
            <th>User</th>
            <th>Buku</th>
            <th>Kategori</th>
            <th>Tgl Pinjam</th>
            <th>Status</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($returns as $loan)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $loan->user->name }}</td>
            <td>{{ $loan->book->judul }}</td>
            <td>{{ $loan->book->category->name ?? '-' }}</td>
            <td>{{ $loan->tanggal_pinjam }}</td>
            <td>Dikembalikan</td>
        </tr>
        @endforeach
    </tbody>
</table>