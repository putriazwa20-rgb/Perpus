<x-guest-layout>

    <h2 style="text-align:center; margin-bottom:20px;">
        Login Petugas
    </h2>

    <form method="POST" action="/petugas/login">
    @csrf


        <div>
            <x-input-label for="email" value="Email Petugas" />
            <x-text-input id="email" type="email" name="email" required />
        </div>

        <div>
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" type="password" name="password" required />
        </div>

        <button type="submit" class="auth-button">
            Login Petugas
        </button>
    </form>

</x-guest-layout>
