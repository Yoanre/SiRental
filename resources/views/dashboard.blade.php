<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-navy leading-tight">
            Dashboard Pelanggan
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-6 sm:p-8 fade-slide-in">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <span class="inline-block bg-lime text-ink text-xs font-bold px-3 py-1 rounded-full mb-3">
                            Akun Pelanggan
                        </span>
                        <h3 class="text-2xl font-bold text-navy">
                            Selamat datang, {{ auth()->user()->name }}!
                        </h3>
                        <p class="text-sm text-gray-600 mt-1">
                            Anda berhasil login ke {{ config('app.name') }}. Halaman pencarian mobil, pemesanan, dan unggah dokumen akan hadir pada tahap berikutnya.
                        </p>
                    </div>
                    <div class="text-sm text-gray-600 bg-gray-50 border border-gray-200 rounded-xl p-4">
                        <p><span class="font-medium text-ink">Email:</span> {{ auth()->user()->email }}</p>
                        <p class="mt-1"><span class="font-medium text-ink">No. HP:</span> {{ auth()->user()->phone }}</p>
                        <p class="mt-1">
                            <span class="font-medium text-ink">Status Verifikasi:</span>
                            <span class="capitalize">{{ auth()->user()->verification_status }}</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
