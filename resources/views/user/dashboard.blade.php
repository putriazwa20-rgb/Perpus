@extends('user.layouts.app')

@section('content')

<script>
function toggleDropdown() {
    var dropdown = document.getElementById("profileDropdown");
    dropdown.style.display = dropdown.style.display === "block" ? "none" : "block";
}
</script>

<div class="dashboard-container">

    <!-- HEADER -->
    <div class="dashboard-header">
        <div class="logo">LIBRARIZZ</div>
    
    <form action="{{ route('user.books.search') }}" method="GET" 
    style="display:flex; align-items:center;">

    <input type="text" name="search" placeholder="Cari buku..."
        style="padding:8px 12px; border-radius:20px; border:none; width:200px;">

    <button type="submit" 
        style="margin-left:5px; padding:8px 12px; border:none; border-radius:20px; background:#f3e5d8; cursor:pointer;">
        🔍
    </button>
</form>

        <div class="menu">
            <a href="{{ route('user.riwayat_peminjaman') }}">
    Riwayat Peminjaman
</a>
            <a href="{{ route('user.riwayat_pengembalian') }}">Riwayat Pengembalian</a>
        </div>

        <div style="display:flex; align-items:center; gap:20px;">

    <!-- Search nanti kita isi di part 3 -->

    <!-- Profile Dropdown -->
    <div style="position:relative;">
        <button onclick="toggleDropdown()" 
            style="background:#f3e5d8; border:none; border-radius:50%; width:40px; height:40px; cursor:pointer; font-weight:bold;">
            {{ strtoupper(substr(auth()->user()->name,0,1)) }}
        </button>

        <div id="profileDropdown" 
            style="display:none; position:absolute; right:0; top:50px; background:white; border-radius:10px; padding:10px; width:150px; box-shadow:0 5px 15px rgba(0,0,0,0.2);">

            <a href="{{ route('user.profile') }}" 
               style="display:block; padding:8px; text-decoration:none; color:#6b4f3a;">
               Profile
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" 
                    style="border:none; background:none; padding:8px; width:100%; text-align:left; color:red; cursor:pointer;">
                    Logout
                </button>
            </form>
        </div>
    </div>

</div>
    </div>


    <!-- LIST BUKU -->
    <div class="book-grid">

        @foreach ($books as $book)
        <div class="book-card">

            <div class="book-cover">
                <img src="{{ asset('storage/' . $book->cover) }}">
            </div>

            <div class="book-info">
                <h5>{{ $book->judul }}</h5>
                <p>{{ $book->penulis }}</p>
                <p>{{ $book->category->name ?? '-'  }}</p>
            </div>

            <a href="{{ route('user.pinjam.form', $book->id) }}">
    <button>Pinjam</button>
</a>

<form action="{{ route('user.ulasan.form', $book->id) }}" method="GET">
    @csrf
    <button class="btn-ulasan">Ulasan</button>
</form>

        </div>
        @endforeach

    </div>

</div>

@endsection
