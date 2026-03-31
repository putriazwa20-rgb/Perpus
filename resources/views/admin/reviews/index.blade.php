@extends('admin.layouts.app')

@section('content')
<h1>Data Ulasan</h1>

@if(session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif


<div class="table-card">
    <table class="table-custom">
    <thead>
        <tr>
            <th>No</th>
            <th>User</th>
            <th>Buku</th>
            <th>Rating</th>
            <th>Ulasan</th>
        </tr>
    </thead>

    <tbody>
    @forelse($reviews as $review)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $review->user->name }}</td>
        <td>{{ $review->book->judul }}</td>

        <td>
            @for($i = 1; $i <= 5; $i++)
                @if($i <= $review->rating)
                    ⭐
                @else
                    ☆
                @endif
            @endfor
            ({{ $review->rating }}/5)
        </td>

        <td>{{ $review->ulasan }}</td>
    </tr>
    @empty
    <tr>
        <td colspan="5" align="center">
            Belum ada ulasan
        </td>
    </tr>
    @endforelse
</tbody>
</table>
@endsection