<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-navy leading-tight">
            Dashboard Admin
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-6 sm:p-8 fade-slide-in">
                <span class="inline-block bg-navy text-white text-xs font-bold px-3 py-1 rounded-full mb-3">
                    Area Admin
                </span>
                <h3 class="text-2xl font-bold text-navy">
                    Selamat datang, {{ auth()->user()->name }}!
                </h3>
                <p class="text-sm text-gray-600 mt-1">
                    Anda berhasil login sebagai <strong>Admin</strong> di {{ config('app.name') }}. Menu kelola armada, pesanan, pembayaran, dokumen, dan perawatan akan ditambahkan pada tahap berikutnya.
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-6">
                    <div class="bg-gray-50 border border-gray-200 rounded-xl p-4">
                        <p class="text-xs font-medium text-gray-500 uppercase">Kategori Mobil</p>
                        <p class="text-2xl font-bold text-navy mt-1">{{ \App\Models\CarCategory::count() }}</p>
                    </div>
                    <div class="bg-gray-50 border border-gray-200 rounded-xl p-4">
                        <p class="text-xs font-medium text-gray-500 uppercase">Total Mobil</p>
                        <p class="text-2xl font-bold text-navy mt-1">{{ \App\Models\Car::count() }}</p>
                    </div>
                    <div class="bg-gray-50 border border-gray-200 rounded-xl p-4">
                        <p class="text-xs font-medium text-gray-500 uppercase">Zona Waktu</p>
                        <p class="text-lg font-bold text-navy mt-2">{{ config('app.timezone') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
