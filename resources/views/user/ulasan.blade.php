@extends('user.layouts.app')

@section('content')

<div style="
    display:flex;
    flex-direction:column;
    align-items:center;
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

<h2 style="margin-bottom:20px; width:80%; text-align:left;">
    📚 Beri Ulasan
</h2>

<div style="background:#d2b48c; padding:25px; border-radius:20px; width:80%;">

    <div style="display:flex; gap:20px;">

        {{-- Cover --}}
        <div>
            <img src="{{ asset('storage/'.$book->cover) }}" width="80">
        </div>

        {{-- Detail + Form --}}
        <div style="flex:1;">

            <p><strong>Judul:</strong> {{ $book->judul }}</p>
            <p><strong>Penulis:</strong> {{ $book->penulis }}</p>
            <p><strong>Penerbit:</strong> {{ $book->penerbit }}</p>

            <hr>

            <form action="{{ route('user.review.store') }}" method="POST">
                @csrf

                <input type="hidden" name="book_id" value="{{ $book->id }}">

                <div style="margin-bottom:10px;">
                    <label><strong>Rating</strong></label><br>
                    <select name="rating" required style="width:100%; padding:8px; border-radius:8px;">
                        <option value="">-- Pilih Rating --</option>
                        <option value="1">⭐ 1</option>
                        <option value="2">⭐⭐ 2</option>
                        <option value="3">⭐⭐⭐ 3</option>
                        <option value="4">⭐⭐⭐⭐ 4</option>
                        <option value="5">⭐⭐⭐⭐⭐ 5</option>
                    </select>
                </div>

                <div style="margin-bottom:10px;">
                    <label><strong>Ulasan</strong></label><br>
                    <textarea name="ulasan" required 
                        style="width:100%; padding:10px; border-radius:8px;"
                        rows="4"></textarea>
                </div>

                <button type="submit" 
                    style="background:#8b5e3c; color:white; padding:8px 20px; border:none; border-radius:10px;">
                    Kirim Ulasan
                </button>

            </form>

        </div>
    </div>

</div>

</div> 

@endsection