<x-guest-layout>

    <form method="POST" action="{{ route('login') }}">
    @csrf


        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" type="email" name="email" required autofocus />
        </div>

        <div>
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" type="password" name="password" required />
        </div>

            <div style="margin-top: 18px;">
    <button type="submit" class="auth-button">
        Login
    </button>
</div>

<div style="text-align:center; margin-top:14px;">
    <span class="text-sm">
        Belum punya akun?
        <a href="{{ route('register') }}" class="text-brown font-semibold">
            Registrasi
        </a>
    </span>
</div>

    </form>

</x-guest-layout>
