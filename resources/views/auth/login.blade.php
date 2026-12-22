<x-guest-layout>
    <h1 class="text-xl font-bold text-navy mb-1">Masuk ke {{ config('app.name', 'SiRental') }}</h1>
    <p class="text-sm text-gray-600 mb-6">Masukkan email dan kata sandi Anda.</p>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" x-data="{ loading: false }" @submit="loading = true">
        @csrf

        <!-- Email -->
        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Kata Sandi -->
        <div class="mt-4">
            <x-input-label for="password" value="Kata Sandi" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Ingat Saya -->
        <div class="flex items-center justify-between mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-royal shadow-sm focus:ring-royal" name="remember">
                <span class="ms-2 text-sm text-gray-600">Ingat saya</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm text-royal hover:underline" href="{{ route('password.request') }}">
                    Lupa sandi?
                </a>
            @endif
        </div>

        <div class="mt-6">
            <x-primary-button class="w-full justify-center" x-bind:disabled="loading">
                <span x-show="!loading">Masuk</span>
                <span x-show="loading" x-cloak>Memproses...</span>
            </x-primary-button>
        </div>

        <p class="text-sm text-gray-600 text-center mt-5">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-royal font-medium hover:underline">Daftar sekarang</a>
        </p>
    </form>
</x-guest-layout>
