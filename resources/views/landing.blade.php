<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Perpustakaan Digital</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-brown-soft">

    <!-- NAVBAR -->
    <div class="navbar">
    📚 LIBRARIZZ
</div>

<div class="hero-card">
    <h1>Perpustakaan Digital</h1>

    <p>
        Sistem perpustakaan berbasis web yang memudahkan pengguna
        dalam mencari dan meminjam buku secara online dengan cepat dan efisien.
    </p>

    <a href="{{ route('login') }}" class="btn-auth">Login</a>
    <a href="{{ route('register') }}" class="btn-auth">Register</a>
</div>


    <!-- FOOTER -->
    <footer class="footer">
        <p>© 2026 LIBRARIZZ</p>
    </footer>

</body>
</html>
