<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ContentController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Middleware\EnsureActiveAdmin;
use App\Support\SiteContent;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [AuthController::class, 'create'])->name('login');
    Route::post('/admin/login', [AuthController::class, 'store'])->name('login.store');
});
Route::prefix('admin')->name('admin.')->middleware(['auth', EnsureActiveAdmin::class])->group(function () {
    Route::get('/', [ContentController::class, 'dashboard'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
    Route::get('/ulasan', [ReviewController::class, 'index'])->name('reviews.index');
    Route::patch('/ulasan/{review}', [ReviewController::class, 'update'])->name('reviews.update');
    Route::get('/konten/kegiatan', static fn () => redirect()->route('admin.content.edit', 'berita'))->name('old-activities');
    Route::get('/konten/{section}', [ContentController::class, 'edit'])->name('content.edit');
    Route::put('/konten/{section}', [ContentController::class, 'update'])->name('content.update');
    Route::post('/media/{section}', [ContentController::class, 'upload'])->middleware('throttle:30,1')->name('media.upload');
    Route::get('/pengguna', [UserController::class, 'index'])->name('users.index');
    Route::post('/pengguna', [UserController::class, 'store'])->name('users.store');
    Route::put('/pengguna/{user}', [UserController::class, 'update'])->name('users.update');
});
// Legacy preview URLs can no longer bypass login or authorization.
Route::get('/pratinjau-admin/{page?}', function (?string $page = null) {
    if (! $page || $page === 'dashboard') {
        return redirect()->route('admin.dashboard');
    }
    if ($page === 'pengguna-admin') {
        return redirect()->route('admin.users.index');
    }
    $section = match ($page) {
        'daftar-layanan','jadwal-pelayanan' => 'layanan', 'kegiatan' => 'berita', default => $page
    };
    if (isset(SiteContent::definitions()[$section])) {
        Gate::authorize('manage-content', $section);

        return redirect()->route('admin.content.edit', $section);
    }
    abort(404, 'Modul operasional ini belum diaktifkan pada tahap CMS.');
})->middleware(['auth', EnsureActiveAdmin::class]);
