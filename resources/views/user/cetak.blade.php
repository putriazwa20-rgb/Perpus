@extends('user.layouts.app')

@section('content')

<div style="
    display:flex;
    justify-content:center;
    margin-top:40px;
">

    <div style="
        background:white;
        width:380px;
        padding:30px;
        border-radius:14px;
        box-shadow:0 8px 20px rgba(0,0,0,0.08);
        font-family:monospace;
    ">

        <!-- HEADER -->
        <div style="text-align:center; border-bottom:1px dashed #aaa; padding-bottom:10px; margin-bottom:15px;">
            <h2 style="margin:0; color:#8b5e3c;">LIBRARIZZ</h2>
            <small>Bukti Peminjaman</small>
        </div>

        <!-- DATA USER -->
        <div style="display:flex; justify-content:space-between; margin:6px 0;">
            <span>Nama</span>
            <span>{{ $loan->user->name }}</span>
        </div>

        <div style="display:flex; justify-content:space-between; margin:6px 0;">
            <span>Email</span>
            <span>{{ $loan->user->email }}</span>
        </div>

        <div style="border-top:1px dashed #aaa; margin:15px 0;"></div>

        <!-- DATA BUKU -->
        <div style="display:flex; justify-content:space-between; margin:6px 0;">
            <span>Buku</span>
            <span>{{ $loan->book->judul }}</span>
        </div>

        <div style="display:flex; justify-content:space-between; margin:6px 0;">
            <span>Kategori</span>
            <span>{{ $loan->book->category->name ?? '-' }}</span>
        </div>

        <div style="border-top:1px dashed #aaa; margin:15px 0;"></div>

        <!-- TANGGAL -->
        <div style="display:flex; justify-content:space-between; margin:6px 0;">
            <span>Tgl Pinjam</span>
            <span>{{ \Carbon\Carbon::parse($loan->tanggal_pinjam)->format('d-m-Y') }}</span>
        </div>

        <div style="display:flex; justify-content:space-between; margin:6px 0;">
            <span>Jatuh Tempo</span>
            <span>{{ \Carbon\Carbon::parse($loan->due_date)->format('d-m-Y') }}</span>
        </div>

        <div style="display:flex; justify-content:space-between; margin:6px 0;">
            <span>Status</span>
            <span>{{ strtoupper($loan->status) }}</span>
        </div>

        <div style="border-top:1px dashed #aaa; margin:15px 0;"></div>

        <div style="text-align:center; font-size:12px; color:#555;">
            Terima kasih telah meminjam buku 📚 <br>
            Simpan bukti ini sebagai tanda peminjaman.
        </div>

        <!-- BUTTON CETAK -->
        <div style="text-align:center; margin-top:20px;">
            <button onclick="window.print()" style="
                background:#8b5e3c;
                color:white;
                border:none;
                padding:8px 15px;
                border-radius:6px;
                cursor:pointer;
            ">
                🖨 Cetak
            </button>
        </div>

    </div>
</div>

@endsection