<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Jadikan akun terdaftar sebagai admin: php artisan toko:admin email@anda.com
Artisan::command('toko:admin {email}', function (string $email) {
    $ok = \App\Models\User::where('email', $email)->update(['role' => 'admin']);
    $this->info($ok ? 'Berhasil.' : 'Email tidak ditemukan.');
});
