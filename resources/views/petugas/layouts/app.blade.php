<!DOCTYPE html>
<html>
<head>
    <title>Petugas - Perpustakaan Digital</title>

    <style>
        .title{
font-weight:600;
margin-bottom:20px;
}

/* CARD */
.card-form{
background:white;
padding:30px;
border-radius:15px;
box-shadow:0 4px 15px rgba(0,0,0,0.08);
max-width:800px;
}

/* GRID */
.form-grid{
display:grid;
grid-template-columns:1fr 1fr;
gap:20px;
}

/* GROUP */
.form-group{
display:flex;
flex-direction:column;
}

.form-group label{
margin-bottom:6px;
font-weight:500;
}

.form-group input,
.form-group select{
padding:10px;
border:1px solid #ddd;
border-radius:8px;
}

/* ACTION */
.form-action{
margin-top:25px;
display:flex;
justify-content:flex-end;
gap:10px;
}

        body{
            margin:0;
            font-family: Arial, Helvetica, sans-serif;
            background:#e7ded6;
        }

        .sidebar{
            width:250px;
            height:100vh;
            background:linear-gradient(#8b5e3c,#5c3b22);
            color:white;
            position:fixed;
            padding:20px;
        }

        .sidebar h2{
            margin-bottom:30px;
        }

        .sidebar a{
            display:block;
            color:white;
            text-decoration:none;
            padding:12px;
            border-radius:6px;
            margin-bottom:10px;
        }

        .sidebar a:hover{
            background:rgba(255,255,255,0.2);
        }

        .content{
            margin-left:270px;
            padding:40px;
        }

        .card-peminjaman{
background:white;
padding:25px;
border-radius:15px;
box-shadow:0 6px 20px rgba(0,0,0,0.08);
overflow-x:auto;
}

.table-peminjaman{
width:100%;
border-collapse:collapse;
font-size:14px;
}

.table-peminjaman thead{
background:#5a3e2b;
}

.table-peminjaman th{
padding:14px;
text-align:left;
font-weight:600;
}

.table-peminjaman td{
padding:14px;
border-top:1px solid #eee;
}

.table-peminjaman tr:hover{
background:#fafafa;
}

.badge{
padding:6px 12px;
border-radius:20px;
font-size:12px;
font-weight:600;
}

.badge.primary{
background:#dbeafe;
color:#1d4ed8;
}

.badge.success{
background:#d1fae5;
color:#065f46;
}

.badge.warning{
background:#fef3c7;
color:#92400e;
}

.badge.danger{
background:#fee2e2;
color:#991b1b;
}

.card-box{
background:white;
padding:25px;
border-radius:15px;
box-shadow:0 6px 20px rgba(0,0,0,0.08);
}

.filter-box{
display:flex;
gap:15px;
align-items:end;
margin-bottom:20px;
flex-wrap:wrap;
}

.input-group{
display:flex;
flex-direction:column;
font-size:14px;
}

.filter-bar{
display:flex;
gap:15px;
align-items:end;
margin-bottom:20px;
flex-wrap:wrap;
}

.filter-item{
display:flex;
flex-direction:column;
font-size:14px;
}

.filter-item input{
padding:6px 8px;
border:1px solid #ddd;
border-radius:6px;
}

/* BUTTON */

.btn-filter{
background:#3b82f6;
color:white;
border:none;
padding:8px 14px;
border-radius:6px;
cursor:pointer;
}

.btn-reset{
background:#6b7280;
color:white;
padding:8px 14px;
border-radius:6px;
text-decoration:none;
}

.btn-pdf{
background:#ef4444;
color:white;
padding:8px 14px;
border-radius:6px;
text-decoration:none;
}
    </style>

</head>

<body>

<div class="sidebar">

    <h2>📚 PETUGAS</h2>

    <a href="{{ route('petugas.dashboard') }}">Dashboard</a>

    <a href="{{ route('petugas.books.index') }}">Data Buku</a>

    <a href="{{ route('petugas.peminjaman.index') }}">Data Peminjaman</a>

    <a href="{{ route('petugas.pengembalian.index') }}">Data Pengembalian</a>

    <form method="POST" action="{{ route('petugas.logout') }}">
        @csrf
        <button style="margin-top:20px;background:red;color:white;border:none;padding:10px;border-radius:5px">
            Logout
        </button>
    </form>

</div>

<div class="content">

    @yield('content')

</div>

</body>
</html>