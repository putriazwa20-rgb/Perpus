@extends('user.layouts.app')

@section('content')

@php
    $rataRating = $book->reviews()->avg('rating');
    $totalReview = $book->reviews()->count();
@endphp

<div style="
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
">

<div style="
    background:white;
    padding:30px;
    border-radius:25px;
    width:700px;
    box-shadow:0 8px 20px rgba(0,0,0,0.1);
">

<div style="
    background:#7a4f1c;
    padding:20px 40px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    border-radius:20px;
    margin:30px auto;
    width:80%;
">

    <h2 style="color:white; margin:0;">LIBRARIZZ</h2>

    <a href="{{ route('user.dashboard') }}"
       style="
       background:#e6d2b5;
       padding:8px 18px;
       border-radius:20px;
       text-decoration:none;
       font-weight:bold;
       color:#7a4f1c;">
        ← Kembali
    </a>

</div>

    <h2 style="margin-bottom:20px;">📖 Pinjam Buku</h2>

    {{-- CARD COKLAT --}}
    <div style="
        background:#e6d5c3;
        padding:25px;
        border-radius:20px;
        display:flex;
        gap:25px;
        align-items:flex-start;
    ">

        {{-- COVER --}}
        <div>
            @if($book->cover)
                <img src="{{ asset('storage/'.$book->cover) }}" width="80">"
            @else
                <div style="
                    width:150px;
                    height:220px;
                    background:#c8b6a6;
                    border-radius:15px;
                    display:flex;
                    align-items:center;
                    justify-content:center;
                ">
                    No Cover
                </div>
            @endif
        </div>

        {{-- DETAIL --}}
        <div style="flex:1;">
            <p><strong>Judul:</strong> {{ $book->judul }}</p>
            <p><strong>Penulis:</strong> {{ $book->penulis }}</p>
            <p><strong>Penerbit:</strong> {{ $book->penerbit }}</p>
            <p><strong>Stok:</strong> {{ $book->stok }}</p>

            <hr style="margin:10px 0;">

            @if($book->average_rating)
                ⭐ {{ number_format($book->average_rating,1) }}/5
            @else
                <em>Belum ada rating</em>
            @endif
        </div>

    </div>

    {{-- FORM PINJAM --}}
    <form method="POST" action="{{ route('user.pinjam', $book->id) }}" style="margin-top:25px;">
        @csrf

        <div style="margin-bottom:15px;">
            <label><strong>No Telepon</strong></label><br>
            <input type="text" name="no_telepon"
                   style="
                        width:100%;
                        padding:8px;
                        border-radius:10px;
                        border:1px solid #ccc;
                   ">
        </div>

        <div style="margin-bottom:15px;">
            <label><strong>Tanggal Pinjam</strong></label><br>
            <input type="text" value="{{ date('d/m/Y') }}" readonly
                   style="
                        width:100%;
                        padding:8px;
                        border-radius:10px;
                        border:1px solid #ccc;
                        background:#f5f5f5;
                   ">
        </div>

        <div style="margin-bottom:20px;">
            <label><strong>Durasi Peminjaman</strong></label><br>
            <select name="durasi"
                    style="
                        width:100%;
                        padding:8px;
                        border-radius:10px;
                        border:1px solid #ccc;
                    ">
                <option value="">-- Pilih Durasi --</option>
                <option value="3">3 Hari</option>
                <option value="5">5 Hari</option>
                <option value="7">7 Hari</option>
            </select>
        </div>

        <button type="submit"
            style="
                background:#8b5e3c;
                color:white;
                padding:10px 20px;
                border:none;
                border-radius:12px;
                cursor:pointer;
            ">
            Pinjam Sekarang
        </button>

    </form>

</div>
</div>
</div>
@endsection