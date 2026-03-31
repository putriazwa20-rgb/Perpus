@extends('admin.layouts.app')

@section('content')
<h1>Data Petugas</h1>
<a href="{{ route('admin.petugas.create') }}" class="btn btn-brown">
    + Tambah Petugas
</a>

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
@forelse($petugas as $p)
<tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $p->name }}</td>
    <td>{{ $p->email }}</td>
    <td>
        <form action="{{ route('admin.petugas.destroy', $p->id) }}" method="POST">
            @csrf
            @method('DELETE')

            <button onclick="return confirm('Yakin hapus petugas ini?')" 
            style="background:red;color:white;padding:5px 10px;border:none;border-radius:5px;">
                Hapus
            </button>
        </form>
    </td>
</tr>
@empty
<tr>
    <td colspan="3">Data petugas kosong</td>
</tr>
@endforelse

@if(session('generated_password'))
<div id="passwordModal" class="modal-overlay">
    <div class="modal-box">
        <h3>Password Petugas Berhasil Dibuat</h3>
        <p class="password-text">{{ session('generated_password') }}</p>

        <button onclick="copyPassword()" class="copy-btn">Copy Password</button>
        <button onclick="closeModal()" class="close-btn">Tutup</button>
    </div>
</div>
@endif

<script>
function copyPassword() {
    const passwordElement = document.querySelector('.password-text');
    if (!passwordElement) return;

    const password = passwordElement.innerText;
    navigator.clipboard.writeText(password);
    alert('Password berhasil dicopy!');
}

function closeModal() {
    const modal = document.getElementById('passwordModal');
    if (modal) modal.style.display = 'none';
}
</script>
</script>
</tbody>
</table>
</div>

@endsection
