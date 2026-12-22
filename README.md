# Website Desa Salam

Website Desa Salam, Kecamatan Salam, Kabupaten Magelang. Berisi informasi desa untuk warga dan panel admin untuk mengelola isinya.

![Pemandangan sawah](public/assets/desa-salam/images/sawah-hero.webp)

## Isi website

- **Beranda dan Profil:** gambaran desa, statistik, visi, dan misi
- **Potensi:** pertanian, peternakan, dan perikanan
- **Layanan:** panduan Magelang Smart Service, persyaratan surat, jam kantor, dan kontak desa
- **Berita dan Papan Informasi:** berita, pengumuman, dan kegiatan
- **UMKM:** produk warga dengan tombol pesan lewat WhatsApp
- **Galeri dan Ulasan:** foto desa dan ulasan warga yang ditinjau admin sebelum tampil

Semua isi di atas dikelola lewat panel admin di `/admin`.

## Teknologi

Laravel 13, Blade, Vite, dan SQLite.

## Menjalankan di komputer

Yang dibutuhkan:

- PHP 8.3 atau lebih baru dengan ekstensi `pdo_sqlite`, `sqlite3`, `gd`, `fileinfo`, dan `mbstring`
- Composer
- Node.js dan npm

Pasang untuk pertama kali:

```bash
git clone https://github.com/nainZs/Website-Desa-Salam.git
cd Website-Desa-Salam
composer run setup
php artisan desa:install
php artisan storage:link
```

Buat akun admin. Kata sandi diketik saat diminta, minimal 12 karakter berisi huruf dan angka:

```bash
php artisan desa:admin email@contoh.com
```

Jalankan website, lalu buka `http://127.0.0.1:8000`:

```bash
php artisan serve
```

Setelah mengubah CSS atau JavaScript, jalankan `npm run build`.

## Menjalankan tes

```bash
php artisan test
```

## Susunan folder

| Folder | Isi |
| --- | --- |
| `resources/views/desa-salam/pages` | Halaman publik |
| `resources/views/desa-salam/components` | Bagian yang dipakai berulang, seperti header, footer, dan kartu |
| `resources/views/desa-salam/cms` | Panel admin |
| `resources/css/desa-salam` | Gaya tampilan; warna dan bayangan ada di `soft-tokens.css` |
| `resources/data/cms-sections.json` | Isi bawaan untuk pemasangan baru |
| `app/Support/SiteContent.php` | Pengelolaan dan pemeriksaan isi website |

## Memasang di hosting

1. Arahkan domain ke folder `public`.
2. Atur `.env`: `APP_ENV=production`, `APP_DEBUG=false`, dan `APP_URL` sesuai domain dengan `https://`.
3. Jalankan perintah pemasangan di atas, lalu buat akun admin dengan kata sandi yang kuat.
4. Cadangkan database dan folder `storage/app/public` secara rutin. Keduanya tidak tersimpan di GitHub.

Mesin pencari baru diizinkan setelah `APP_ENV=production`. Peta situs tersedia di `/sitemap.xml` dan bisa didaftarkan ke Google Search Console.
