@extends('user.layouts.app')

@section('content')

@php
    $masihDipinjam = $loans->where('status', 'dipinjam')->count();
@endphp

<div class="container py-5">
    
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

    <div style="padding:60px 0;">

    <!-- Card Putih Besar (Center) -->
    <div style="
        max-width: 900px;
        margin: auto;
        background: white;
        padding: 40px;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    ">

        <h3 style="color:#6b3e26; font-weight:700; margin-bottom:30px;">
            📚 Riwayat Peminjaman
        </h3>

        @forelse($loans as $loan)

        <!-- Card Kecil Per Riwayat -->
        <div style="
            background:#f9f6f3;
            padding:25px;
            border-radius:15px;
            margin-bottom:20px;
        ">

            <h5 style="font-weight:600; margin-bottom:15px;">
                {{ $loan->book->judul }}
            </h5>

            <div style="display:flex; justify-content:space-between; flex-wrap:wrap;">

                <div style="margin-bottom:10px;">
                    <small style="color:#888;">Tanggal Pinjam</small><br>
                    {{ $loan->tanggal_pinjam }}
                </div>

                <div style="margin-bottom:10px;">
                    <small style="color:#888;">Jatuh Tempo</small><br>
                    {{ $loan->jatuh_tempo }}
                </div>

                <div style="margin-bottom:10px;">
                    <small style="color:#888;">Status</small><br>

                   @if($loan->status == 'menunggu')
    <span style="color:#f59e0b; font-weight:600;">Menunggu Konfirmasi</span>

@elseif($loan->status == 'dipinjam')
    <span style="color:#d97706; font-weight:600;">Dipinjam</span>

@elseif($loan->status == 'menunggu_pengembalian')
    <span style="color:#f59e0b; font-weight:600;">Menunggu Konfirmasi Pengembalian</span>

@elseif($loan->status == 'ditolak')
    <span style="color:#dc2626; font-weight:600;">Ditolak</span>

@elseif($loan->status == 'selesai')
    <span style="color:#16a34a; font-weight:600;">Selesai</span>
@endif

                </div>

            </div>

            <div style="margin-top:15px; display:flex; gap:10px; flex-wrap:wrap; align-items:center;">

    {{-- CETAK muncul untuk menunggu & dipinjam --}}
    @if(in_array($loan->status, ['menunggu','dipinjam']))
        <a href="{{ route('user.cetak', $loan->id) }}"
           style="
               background:#8b5e3c;
               color:white;
               padding:8px 15px;
               border-radius:8px;
               text-decoration:none;
               font-size:14px;
           ">
            🖨 Cetak Bukti
        </a>
    @endif


    {{-- KEMBALIKAN hanya jika dipinjam --}}
    @if($loan->status == 'dipinjam')
        <form action="{{ route('user.kembalikan', $loan->id) }}" method="POST" style="margin:0;">
            @csrf
            <button style="
                background:#6b3e26;
                color:white;
                padding:8px 15px;
                border:none;
                border-radius:8px;
                font-size:14px;
                cursor:pointer;
            ">
                🔄 Kembalikan
            </button>
        </form>
    @endif


    {{-- STATUS BUTTON (NON AKTIF) --}}
    @if($loan->status == 'menunggu')
        <span style="
            background:#f59e0b;
            color:white;
            padding:8px 15px;
            border-radius:8px;
            font-size:14px;
        ">
            ⏳ Menunggu Konfirmasi
        </span>

    @elseif($loan->status == 'menunggu_pengembalian')
        <span style="
            background:#f59e0b;
            color:white;
            padding:8px 15px;
            border-radius:8px;
            font-size:14px;
        ">
            ⏳ Menunggu Konfirmasi Pengembalian
        </span>

    @elseif($loan->status == 'ditolak')
        <span style="
            background:#dc2626;
            color:white;
            padding:8px 15px;
            border-radius:8px;
            font-size:14px;
        ">
            ❌ Ditolak
        </span>

    @elseif($loan->status == 'selesai')
        <span style="
            background:#16a34a;
            color:white;
            padding:8px 15px;
            border-radius:8px;
            font-size:14px;
        ">
            ✅ Selesai
        </span>
    @endif

</div>

        </div>

        @empty
            <div style="text-align:center; color:#999; padding:40px 0;">
                Belum ada riwayat peminjaman.
            </div>
        @endforelse

    </div>

</div>

@endsection