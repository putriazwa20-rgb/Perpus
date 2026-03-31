<x-guest-layout>

    <form method="POST" action="{{ route('register') }}">
    @csrf


        <div>
            <x-input-label for="name" value="Nama Lengkap" />
            <x-text-input id="name" type="text" name="name" required />
        </div>

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" type="email" name="email" required />
        </div>

        <div>
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" type="password" name="password" required />
        </div>

        <div>
            <x-input-label for="password_confirmation" value="Konfirmasi Password" />
            <x-text-input id="password_confirmation" type="password" name="password_confirmation" required />
        </div>

        <button type="submit" class="auth-button">
            Register
        </button>

        <div style="text-align:center; margin-top:12px;">
            <a href="{{ route('login') }}" class="text-sm text-brown">
                Sudah punya akun? Login
            </a>
        </div>

    </form>

</x-guest-layout>
