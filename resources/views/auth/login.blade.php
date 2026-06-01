<x-guest-layout>

<form method="POST" action="{{ route('login') }}">

    @csrf

    <h3 class="text-center text-warning mb-4">
        Login
    </h3>

    <div class="mb-3">

        <label>Email</label>

        <input
            type="email"
            name="email"
            class="form-control"
            required>

    </div>

    <div class="mb-3">

        <label>Password</label>

        <input
            type="password"
            name="password"
            class="form-control"
            required>

    </div>

    <button class="btn btn-gold">

        Login

    </button>

    <div class="text-center mt-4">

        Belum punya akun?

        <a href="{{ route('register') }}">

            Register

        </a>

    </div>

</form>

</x-guest-layout>