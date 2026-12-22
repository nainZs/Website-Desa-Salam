<?php

use App\Http\Controllers\ReviewController;
use App\Models\Review;
use App\Support\SiteContent;
use Illuminate\Support\Facades\Route;

Route::name('desa-salam.')->group(function (): void {
    $pages = [
        'beranda' => ['/', 'Beranda'],
        'profil' => ['/profil', 'Profil Desa'],
        'potensi' => ['/potensi', 'Potensi Desa'],
        'layanan' => ['/layanan', 'Layanan Desa'],
        'berita' => ['/berita', 'Berita & Papan Informasi'],
        'umkm' => ['/umkm', 'UMKM Desa Salam'],
        'galeri' => ['/galeri', 'Galeri Desa'],
    ];
    foreach ($pages as $page => [$path, $title]) {
        Route::get($path, static function () use ($page, $title) {
            $public = SiteContent::publicData();
            $home = $page === 'beranda';
            if ($home) {
                $public['summary'] = Review::summary();
                $public['reviews'] = Review::published()->orderByDesc('id')->limit(3)->get(['name', 'rating', 'comment', 'created_at']);
            }

            return view('desa-salam.pages.'.$page, array_merge($public, [
                'active' => $page,
                'title' => $page === 'berita' ? $title : data_get($public['cms'], $page.'.pageTitle', $title),
                'headerClass' => $home ? 'home-header' : '',
                'bodyClass' => $home ? 'home-page' : '',
            ]));
        })->name($page);
    }

    Route::get('/ulasan', [ReviewController::class, 'index'])->name('ulasan');
    Route::post('/ulasan', [ReviewController::class, 'store'])->middleware('throttle:reviews')->name('reviews.store');

    Route::get('/layanan/antrian', static fn () => redirect()->route('desa-salam.layanan'))->name('old-queue');
    Route::get('/kegiatan', static fn () => redirect()->route('desa-salam.berita')->withFragment('papan-informasi'))->name('old-activities');
    Route::get('/berita/terkini', static fn () => redirect()->route('desa-salam.berita'))->name('berita-terkini');

    Route::get('/berita/{slug}', static function (string $slug) {
        $data = SiteContent::publicData();
        $article = collect($data['news'])->firstWhere('slug', $slug);
        abort_unless($article, 404);

        return view('desa-salam.pages.artikel', array_merge($data, ['article' => $article, 'active' => 'berita', 'title' => $article['title'], 'headerClass' => '', 'bodyClass' => '']));
    })->name('artikel');

    Route::get('/sitemap.xml', static function () use ($pages) {
        $urls = array_map(static fn ($page) => route('desa-salam.'.$page), [...array_keys($pages), 'ulasan']);
        foreach (SiteContent::publicData()['news'] as $article) {
            $urls[] = route('desa-salam.artikel', $article['slug']);
        }

        return response()->view('desa-salam.sitemap', ['urls' => $urls])->header('Content-Type', 'application/xml');
    })->name('sitemap');
});
