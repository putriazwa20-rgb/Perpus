<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard User</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- CSS USER -->
    <link rel="stylesheet" href="{{ asset('css/user.css') }}">

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f5f5;
        }

.text-brown {
    color: #6b3e26;
}

.btn-brown {
    background-color: #8b5e3c;
    color: white;
    border: none;
}

.btn-brown:hover {
    background-color: #6b3e26;
}

@media print {
    nav, .btn {
        display: none !important;
    }
}
    </style>
</head>
<body>

    @yield('content')

</body>
</html>
