# Website Desa Salam • Panduan pembaruan 14 Desember 2026

Paket Laravel ini memuat halaman publik dan panel admin. Pilih bagian 1 jika website sudah berjalan di Laragon. Bagian 2 khusus untuk proyek dengan database kosong.

## 1. Memperbarui website yang sudah berjalan

### Sebelum menyalin file

1. Masuk ke **Pengguna Admin** pada website lama. Periksa setiap akun. Setelah migrasi, semua Editor dan Operator yang aktif mendapat akses penuh, termasuk mengelola akun lain. Nonaktifkan akun yang sudah tidak bertugas. Akun yang sudah nonaktif akan tetap nonaktif.
2. Salin informasi agenda yang masih relevan untuk diumumkan kembali. Konten modul Kegiatan lama tetap ada di database. Sistem tidak otomatis menerbitkannya ke Papan Informasi.
3. Hentikan server Laravel dan Vite dengan Ctrl+C di terminal masing-masing. Biarkan MySQL aktif di Laragon.
4. Salin seluruh folder proyek ke tempat cadangan. Di phpMyAdmin, pilih database `desa_salam`, buka **Export**, pilih **Quick** dan format **SQL**, lalu unduh hasilnya. Pastikan file SQL tersimpan dan ukurannya tidak nol.
5. Ekstrak `desa-salam.zip` ke folder sementara. Salin **isi** folder `desa-salam` hasil ekstrak ke `C:\laragon\www\desa-salam`. Pilih ganti untuk file bernama sama. Pastikan hanya ada satu tingkat folder proyek dan file `artisan` berada langsung di dalamnya.
6. Pertahankan `.env`, nilai `APP_KEY`, folder `storage` beserta foto unggahan, `vendor`, dan `node_modules` lama. Jangan menimpa `.env` dengan `.env.example`. Cek `DB_CONNECTION=mysql` dan `DB_DATABASE=desa_salam` di `.env` sebelum menjalankan migrasi.

### Perintah pembaruan

Buka Terminal Laragon atau PowerShell di VS Code. Jalankan baris berikut satu per satu. Jika satu perintah gagal, selesaikan penyebabnya sebelum melanjutkan.

```powershell
cd C:\laragon\www\desa-salam
composer install
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan migrate
php artisan desa:install
```

`migrate` menambahkan tabel ulasan dan menyatukan akses admin. Peran lama Editor dan Operator disimpan pada kolom `role_before_unification`. `desa:install` hanya mengisi bagian konten yang belum ada. **Jangan menjalankan `migrate:fresh`, `migrate:refresh` atau `db:wipe` pada database yang berisi data desa.**

Bila `public\storage` belum ada, jalankan `php artisan storage:link` sekali agar foto unggahan dapat ditampilkan. Jika tautan sudah berfungsi, lewati langkah ini. Gunakan akun yang sudah ada. Pemilik akun yang aksesnya berubah perlu masuk kembali.

```powershell
php artisan serve --host=127.0.0.1 --port=8000
```

Buka [website](http://127.0.0.1:8000) dan [login admin](http://127.0.0.1:8000/admin/login). Lanjutkan ke bagian 3.

## 2. Instalasi baru dengan database kosong

1. Aktifkan MySQL. Buat database **kosong** di phpMyAdmin. Gunakan nama lain bila `desa_salam` sudah dipakai. Ekstrak ke folder baru. Buka terminal di folder yang berisi `artisan`.
2. Jalankan `composer install`, kemudian `Copy-Item .env.example .env` di PowerShell. Khusus instalasi baru ini, jalankan `php artisan key:generate`.
3. Di `.env`, isi `APP_URL=http://127.0.0.1:8000`, `DB_CONNECTION=mysql`, `DB_HOST=127.0.0.1`, `DB_PORT=3306` bila menggunakan port bawaan, `DB_DATABASE`, `DB_USERNAME`, serta `DB_PASSWORD` sesuai konfigurasi lokal. Hapus tanda pagar di depan baris pengaturan yang dipakai. Jangan membagikan file ini.
4. Ganti email dan nama contoh di bawah dengan milik petugas pertama. Perintah pembuatan akun akan meminta kata sandi dua kali. Gunakan minimal 12 karakter dengan huruf dan angka.

```powershell
php artisan config:clear
php artisan migrate
php artisan desa:install
php artisan storage:link
php artisan desa:admin admin@example.com --name="Admin Desa"
php artisan serve
```

Paket tidak berisi akun bawaan, kata sandi, data ulasan atau salinan database. Isi awal seperti foto, berita, jumlah penduduk dan jadwal merupakan contoh. Cocokkan dengan informasi desa sebelum peluncuran.

## 3. Cara menggunakan fitur

### Layanan dan Magelang Smart Service

- Buka [Layanan](http://127.0.0.1:8000/layanan). Tombol **Unduh di Google Play** dan kode QR di tampilan desktop membuka [Magelang Smart Service](https://play.google.com/store/apps/details?id=com.magelangkab.magelang_smart_service). Di ponsel, gunakan tombol langsung.
- Website menampilkan persyaratan dan jam kantor. Semua proses pengajuan berlangsung di aplikasi MSS. Website tidak membuat nomor antrean, menyimpan berkas pemohon, atau menyinkronkan status dengan MSS.
- Perbarui informasi melalui menu **Layanan & Jam Kantor**. Jika alamat aplikasi berubah, perbarui alamat pada `config/services.php` dan buat ulang kode QR `public/assets/desa-salam/mss-google-play.svg` agar tujuan keduanya tetap sama.

### Berita, pengumuman, dan kegiatan

1. Dari Dashboard pilih **Buat Pengumuman** atau buka **Berita & Informasi**, lalu pilih **+ Buat pengumuman**.
2. Gunakan kategori **Pengumuman** atau **Kegiatan**. Isi **Tanggal publikasi** dengan tanggal berita diterbitkan. Cantumkan hari, tanggal kegiatan, jam, dan lokasi di deskripsi singkat agar terbaca langsung dari papan. Tambahkan isi lengkap dan foto.
3. Tekan **Simpan perubahan**. Periksa [Papan Informasi](http://127.0.0.1:8000/berita#papan-informasi). Urutan teratas di panel muncul dahulu. Beranda menampilkan hingga tiga pemberitahuan dan halaman Berita hingga lima. Semua artikel tetap tersedia melalui daftar dan pencarian berita.
4. Untuk berita biasa, pilih **+ Buat berita** dan gunakan kategori sesuai topik, misalnya Pemerintahan. Setelah kegiatan selesai, ubah kategori pengumuman menjadi kategori berita biasa jika ingin menyimpannya tanpa menampilkan di papan. Tidak ada jadwal terbit atau penarikan otomatis.

### Ulasan pengguna

1. Warga membuka [Ulasan](http://127.0.0.1:8000/ulasan), memilih 1–5 bintang, lalu menulis 5–600 karakter tentang pengalaman menggunakan website. Nama tampilan boleh dikosongkan agar tampil sebagai Anonim. Tidak perlu akun. Hindari menulis NIK, telepon, alamat pribadi atau data orang lain.
2. Di [Ulasan Pengguna](http://127.0.0.1:8000/admin/ulasan), buka tab **Menunggu**. Terbitkan masukan yang relevan, termasuk kritik. Tolak spam dan kiriman yang berisi informasi pribadi.
3. Hanya ulasan berstatus **Terbit** yang terlihat dan masuk perhitungan rata-rata. Pilih **Tarik dari publik** untuk menyembunyikan ulasan. Ulasan dapat diterbitkan kembali dari tab **Ditolak**. Admin tidak mengedit isi atau jumlah bintang warga.
4. Batas pengiriman adalah lima percobaan per alamat IP dalam sepuluh menit. Warga yang memakai jaringan yang sama dapat berbagi batas ini.

### Akun dan konten

Gunakan satu akun per petugas. Semua admin aktif dapat mengelola konten, moderasi dan akun lain. Tidak ada pilihan peran. Admin tidak bisa menonaktifkan akun sendiri atau admin aktif terakhir. Nonaktifkan akun petugas yang berhenti melalui [Pengguna Admin](http://127.0.0.1:8000/admin/pengguna).

Edit empat angka statistik dan foto melalui **Beranda**, visi dan misi melalui **Profil Desa**, serta foto dan isi lain melalui menu terkait. Teks navigasi dan tombol tetap mengikuti desain. Jika muncul peringatan konten telah diperbarui oleh petugas lain, simpan catatan perubahan Anda, muat ulang, lalu terapkan kembali pada versi terkini.

## 4. Pemeriksaan setelah pembaruan

- Buka halaman publik di jendela privat. Pastikan sudah tidak ada pendaftaran layanan atau menu agenda. Tautan lama `/layanan/antrian` menuju Layanan dan `/kegiatan` menuju Papan Informasi.
- Coba tombol Google Play dari ponsel dan pindai QR di layar komputer. Periksa foto lama dan jam kantor.
- Uji publikasi pengumuman dan moderasi ulasan di salinan lokal. Pastikan ulasan belum terbit tidak memengaruhi nilai. Hindari membuat ulasan percobaan pada website resmi.
- Masuk memakai dua akun aktif yang berbeda. Keduanya harus memperoleh menu yang sama. Pastikan akun nonaktif gagal masuk.

## 5. Bila ada kendala

- **Tampilan lama atau tanpa gaya.** File produksi sudah ada di `public/build`. Hentikan Vite. Jika masih ada penanda `public/hot` saat Vite mati, hapus hanya file penanda itu. Tekan Ctrl+Shift+R. Untuk pengembangan CSS atau JavaScript, jalankan `npm ci`, lalu `npm run dev`. Setelah selesai, jalankan `npm run build`.
- **Tabel reviews belum ditemukan.** Periksa nama database di `.env`, jalankan `php artisan config:clear`, lalu `php artisan migrate:status`. Jalankan `php artisan migrate` jika ada migrasi tertunda.
- **Foto unggahan tidak muncul.** Pastikan folder lama `storage/app/public` masih utuh dan `public/storage` mengarah ke sana.
- **Kembali ke versi lama.** Hentikan server, cadangkan dulu perubahan baru, lalu pulihkan folder proyek dan database SQL dari waktu cadangan yang sama. Hindari rollback sembarangan karena dapat menghapus tabel ulasan. Uji pemulihan di database terpisah sebelum mengganti data yang digunakan.

Uji otomatis pengembang dijalankan pada database uji terpisah. Jangan gunakan database desa untuk menjalankan pengujian.
