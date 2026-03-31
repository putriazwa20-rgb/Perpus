<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin - Perpustakaan Digital</title>

    {{-- CSS ADMIN --}}
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>

<div class="admin-wrapper">

    {{-- SIDEBAR --}}
    <div class="sidebar">
        <h2>📚 ADMIN</h2>

        <a href="/admin/dashboard">Dashboard</a>
        <a href="/admin/books">Data Buku</a>
        <a href="/admin/categories">Data Kategori</a>
        <a href="/admin/users">Data User</a>
        <a href="/admin/petugas">Data Petugas</a>
        <a href="/admin/loans">Data Peminjaman</a>
        <a href="{{ route('admin.returns.index') }}">
            Data Pengembalian
        </a>
        <a href="/admin/reviews">Data Ulasan</a>
    </div>

    {{-- CONTENT --}}
    <div class="content">
        @yield('content')
    </div>

</div>

</body>
</html>
