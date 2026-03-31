@extends('admin.layouts.app')

@section('content')

<div class="container pt-4 pb-4 mt-3">

    <!-- Judul -->
    <div class="d-flex justify-content-between align-items-center mb-5 mt-4">
        <h1 class="fw-bold">📚 Data Buku</h1>

        <a href="{{ route('admin.books.create') }}"
   class="btn fw-semibold"
   style="
        background:#7b4b00;
        color:white;
        border-radius:12px;
        padding:8px 18px;
        text-decoration:none;
   ">
    + Tambah Buku
</a>

    <!-- Card Besar -->
    <div class="mx-auto"
         style="max-width:1000px;
                background:#ffffff;
                border-radius:40px;
                padding:30px;
                box-shadow:0 10px 10px rgba(0,0,0,0.1);">

        <div class="table-responsive">
            <table class="dashboard-table">

                <thead style="background:#7b4b00; color:white;">
                    <tr class="text-center">
                        <th>No</th>
                        <th>Cover</th>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th>Kategori</th>
                        <th>Tahun Terbit</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($books as $index => $book)
                    <tr class="text-center border-bottom">

                        <td>{{ $index + 1 }}</td>

                        <td>
                            @if($book->cover)
                                <img src="{{ asset('storage/'.$book->cover) }}"
                                     width="45"
                                     style="border-radius:8px;">
                            @else
                                -
                            @endif
                        </td>

                        <td class="fw-semibold">{{ $book->judul }}</td>
                        <td>{{ $book->penulis }}</td>
                        <td>{{ $book->category->name ?? '-' }}</td>
                        <td>{{ $book->tahun_terbit ?? '-' }}</td>
                        <td>{{ $book->stok }}</td>

                        <td>
                            <a href="{{ route('admin.books.edit',$book->id) }}"
                               class="btn btn-sm"
                               style="background:#e6c79c;">
                                Edit
                            </a>

                            <form action="{{ route('admin.books.destroy',$book->id) }}"
                                  method="POST"
                                  class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">
                                    Hapus
                                </button>
                            </form>
                        </td>

                    </tr>
                    @endforeach
                </tbody>

            </table>
        </div>

    </div>

</div>

@endsection