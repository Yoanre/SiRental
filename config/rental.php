<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Jeda Antar Sewa (Jam)
    |--------------------------------------------------------------------------
    | Waktu pembersihan dan pemeriksaan mobil di antara dua pesanan.
    | Hanya berlaku antar bookings, tidak berlaku untuk jadwal perawatan.
    */
    'buffer_hours' => 2,

    /*
    |--------------------------------------------------------------------------
    | Batas Waktu Pembayaran (Jam)
    |--------------------------------------------------------------------------
    | Durasi awal pelanggan menyelesaikan pembayaran setelah pesanan dibuat.
    */
    'payment_expiry_hours' => 2,

    /*
    |--------------------------------------------------------------------------
    | Perpanjangan Batas Bayar Saat Bukti Ditolak (Jam)
    |--------------------------------------------------------------------------
    | Ketika admin menolak bukti transfer, expires_at diperpanjang sekali
    | selama durasi ini agar pelanggan sempat mengunggah ulang bukti baru.
    */
    'payment_resubmit_extension_hours' => 2,

    /*
    |--------------------------------------------------------------------------
    | Aturan Denda Keterlambatan (Contoh)
    |--------------------------------------------------------------------------
    | Persentase dari tarif harian per jam terlambat (maksimal 1 hari tarif).
    | Keterlambatan > 24 jam dihitung per hari sebagai perpanjangan.
    */
    'late_fee_percent_per_hour' => 10,
    'late_fee_max_days' => 1,

    /*
    |--------------------------------------------------------------------------
    | Aturan Pembatalan & Refund (Sementara)
    |--------------------------------------------------------------------------
    | Gratis sebelum dibayar. Setelah dibayar, refund 100% jika dibatalkan
    | minimal 24 jam sebelum start_date, selain itu dipotong (refund 50%).
    */
    'cancellation_full_refund_hours' => 24,
    'cancellation_partial_refund_percent' => 50,

    /*
    |--------------------------------------------------------------------------
    | Batas Ukuran Unggahan Dokumen & Bukti (KB)
    |--------------------------------------------------------------------------
    | Format yang diizinkan: JPG, PNG, PDF (dokumen) dan JPG, PNG (bukti/foto).
    */
    'upload_max_kb' => 2048,

    /*
    |--------------------------------------------------------------------------
    | Nomor WhatsApp Admin (Contoh)
    |--------------------------------------------------------------------------
    | Gunakan format internasional tanpa tanda + atau spasi, contoh: 6281234567890.
    */
    'admin_whatsapp' => env('RENTAL_ADMIN_WHATSAPP', '6281234567890'),

    /*
    |--------------------------------------------------------------------------
    | Informasi Rekening Bank Transfer Manual (Contoh)
    |--------------------------------------------------------------------------
    */
    'bank_account' => [
        'bank_name' => env('RENTAL_BANK_NAME', 'BCA'),
        'account_number' => env('RENTAL_BANK_NUMBER', '1234567890'),
        'account_holder' => env('RENTAL_BANK_HOLDER', 'SiRental Indonesia'),
    ],

];
