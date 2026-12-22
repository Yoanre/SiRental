<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'SiRental') }} — Rental Mobil Mudah &amp; Transparan</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-ink bg-white antialiased">
        <div class="min-h-screen flex flex-col">
            <!-- Navbar -->
            <header class="border-b border-gray-100 bg-white">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                    <a href="/" class="text-xl font-bold text-navy tracking-tight">
                        {{ config('app.name', 'SiRental') }}
                    </a>

                    <nav class="flex items-center gap-3">
                        @auth
                            <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}"
                               class="inline-flex items-center px-4 py-2 bg-royal text-white text-sm font-bold rounded-xl hover:bg-navy transition duration-200 ease-out">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}"
                               class="px-4 py-2 text-sm font-medium text-ink hover:text-royal transition duration-200 ease-out">
                                Masuk
                            </a>
                            <a href="{{ route('register') }}"
                               class="inline-flex items-center px-4 py-2 bg-royal text-white text-sm font-bold rounded-xl hover:bg-navy transition duration-200 ease-out">
                                Daftar
                            </a>
                        @endauth
                    </nav>
                </div>
            </header>

            <!-- Hero Placeholder -->
            <main class="flex-1 flex items-center">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24 fade-slide-in">
                    <span class="inline-block bg-lime text-ink text-xs font-bold px-3 py-1 rounded-full mb-5">
                        Tahap 1 · Fondasi Siap
                    </span>
                    <h1 class="text-3xl sm:text-5xl font-bold text-navy leading-tight max-w-2xl">
                        Rental mobil tanpa bentrok jadwal dan ribet hitung manual.
                    </h1>
                    <p class="text-base sm:text-lg text-gray-600 mt-5 max-w-xl">
                        Pilih tanggal, cek mobil yang tersedia, dan pesan secara online dengan harga, deposit, serta denda yang terhitung otomatis.
                    </p>
                    <div class="flex flex-wrap items-center gap-4 mt-8">
                        <a href="{{ route('register') }}"
                           class="inline-flex items-center px-6 py-3 bg-royal text-white text-sm font-bold rounded-xl hover:bg-navy transition duration-200 ease-out shadow-sm">
                            Mulai Daftar
                        </a>
                        <a href="{{ route('login') }}"
                           class="inline-flex items-center px-6 py-3 bg-white border border-gray-300 text-ink text-sm font-bold rounded-xl hover:border-navy hover:text-navy transition duration-200 ease-out">
                            Masuk ke Akun
                        </a>
                    </div>
                </div>
            </main>

            <!-- Footer -->
            <footer class="bg-navy text-white py-6">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-sm text-white/80">
                    &copy; {{ date('Y') }} {{ config('app.name', 'SiRental') }}. Zona waktu: {{ config('app.timezone') }}.
                </div>
            </footer>
        </div>
    </body>
</html>
