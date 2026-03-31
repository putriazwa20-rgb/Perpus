<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin - Perpustakaan Digital</title>
    @vite(['resources/css/app.css'])
</head>
<body>

<div class="admin-wrapper">
    <!-- SIDEBAR -->
    <aside class="sidebar">
        <h2 class="sidebar-title">📚 ADMIN</h2>

        <ul class="sidebar-menu">
            <li><a href="/admin/dashboard">Dashboard</a></li>
            <li><a href="/admin/books">Data Buku</a></li>
            <li><a href="/admin/categories">Data Kategori</a></li>
            <li><a href="/admin/users">Data User</a></li>
            <li><a href="/admin/petugas">Data Petugas</a></li>
            <li><a href="/admin/loans">Data Peminjaman</a></li>
            <li><a href="/admin/returns">Data Pengembalian</a></li>
            <li><a href="/admin/reviews">Data Ulasan</a></li>
        </ul>
    </aside>

    <!-- KONTEN -->
    <main class="admin-content">
        @yield('content')
    </main>
</div>

</body>
</html>
