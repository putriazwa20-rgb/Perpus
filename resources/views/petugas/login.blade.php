<form method="POST" action="{{ route('petugas.login.process') }}">
    @csrf

    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>

    <button type="submit">Login Petugas</button>
</form>