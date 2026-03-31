@extends('user.layouts.app')

@section('content')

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

    <!-- Card Putih Besar -->
    <div style="
        max-width: 900px;
        margin: auto;
        background: white;
        padding: 40px;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    ">

        <h3 style="color:#6b3e26; font-weight:700; margin-bottom:30px;">
            📖 Riwayat Pengembalian
        </h3>

        @forelse($loans as $loan)

        <!-- Card kecil -->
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
                    <small style="color:#888;">Tanggal Kembali</small><br>
                    {{ $loan->tanggal_kembali ?? '-' }}
                </div>

                <div style="margin-bottom:10px;">
                    <small style="color:#888;">Status</small><br>
                    <span style="color:#16a34a; font-weight:600;">
                        Dikembalikan
                    </span>
                </div>

            </div>

        </div>

        @empty
            <div style="text-align:center; color:#999; padding:40px 0;">
                Belum ada riwayat pengembalian.
            </div>
        @endforelse

    </div>

</div>


@endsection