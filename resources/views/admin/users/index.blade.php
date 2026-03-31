@extends('admin.layouts.app')

@section('content')
<h1>Data User</h1>

@if(session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="table-card">
<table class="dashboard-table">
<thead>
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>Email</th>
    <th>Aksi</th>
</tr>
</thead>
<tbody>
@forelse($users as $user)
<tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $user->name }}</td>
    <td>{{ $user->email }}</td>
    <td>
    <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" 
          onsubmit="return confirm('Yakin ingin menghapus user ini?')">
        @csrf
        @method('DELETE')
        <button class="btn-danger">Hapus</button>
    </form>
</td>
</tr>
@empty
<tr>
    <td colspan="3">Data user kosong</td>
</tr>
@endforelse
</tbody>
</table>
</div>

@endsection
