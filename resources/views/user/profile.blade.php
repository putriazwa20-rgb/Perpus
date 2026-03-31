@extends('user.layouts.app')

@section('content')

<div style="max-width:500px; margin:40px auto; background:#f3e5d8; padding:30px; border-radius:20px; text-align:center; box-shadow:0 10px 25px rgba(0,0,0,0.1);">

    <div style="background:#8b5e3c; width:80px; height:80px; border-radius:50%; margin:auto; display:flex; align-items:center; justify-content:center; color:white; font-size:30px;">
        {{ strtoupper(substr(auth()->user()->name,0,1)) }}
    </div>

    <h2 style="margin-top:15px; color:#6b4f3a;">
        {{ auth()->user()->name }}
    </h2>

    <p style="color:#8b6f47;">
        {{ auth()->user()->email }}
    </p>

    <hr style="margin:20px 0; border-color:#d2b48c;">

    <p style="color:#6b4f3a;">
        Terima kasih telah menggunakan <strong>LIBRARIZZ</strong> 🤎
    </p>

</div>

@endsection