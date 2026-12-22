<?php

use App\Models\User;
use App\Support\SiteContent;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('desa:install', function () {
    foreach (SiteContent::definitions() as $section => $definition) {
        App\Models\SiteContent::firstOrCreate(['section' => $section], ['data' => $definition['defaults'], 'revision' => 1]);
    }
    $this->info('Konten awal siap. Konten yang sudah ada tetap dipertahankan.');
});
Artisan::command('desa:admin {email} {--name=Administrator Desa}', function () {
    $email = $this->argument('email');
    if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $this->error('Email tidak valid.');

        return 1;
    }
    if (User::where('email', $email)->exists()) {
        $this->error('Email sudah digunakan. Akun tidak diubah.');

        return 1;
    }
    $password = $this->secret('Kata sandi baru (minimal 12 karakter, huruf dan angka)');
    $confirm = $this->secret('Ulangi kata sandi');
    if ($password !== $confirm || strlen($password ?? '') < 12 || ! preg_match('/[a-zA-Z]/', $password) || ! preg_match('/[0-9]/', $password)) {
        $this->error('Kata sandi tidak memenuhi syarat atau konfirmasi berbeda.');

        return 1;
    }
    $user = new User;
    $user->forceFill(['name' => $this->option('name'), 'email' => $email, 'password' => $password, 'role' => 'administrator', 'is_active' => true])->save();
    $this->info('Administrator dibuat. Masuk melalui /admin/login.');
});
