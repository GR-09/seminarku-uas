# SeminarKu

Project ini dibuat untuk memenuhi tugas UAS mata kuliah Rekayasa Web.

Nama: Gandhi Rusdiana
NIM: 251011700683
Kelas: 03SIFE005
Prodi: S1 Sistem Informasi - Universitas Pamulang

## Tentang Aplikasi
SeminarKu adalah web sederhana pakai Laravel buat ngatur event seminar dan pendaftaran peserta. Di sini peserta bisa cari seminar, daftar, dapat kode tiket otomatis (`SMN-YYYY-XXXX`), sama upload bukti bayar. Nanti admin yang ngecek dan verifikasi pembayarannya.

## Fitur yang Dibuat
- Login, register, logout dengan 2 role (admin dan peserta). Kalau akses halaman yang bukan haknya bakal muncul error 403.
- Sudah pakai keamanan dasar Laravel kayak `@csrf`, hash password, dan batas percobaan login (throttle).
- Halaman Admin:
  - Lihat ringkasan jumlah event, peserta, pendaftaran, dan total pendapatan yang sudah valid.
  - Tambah, edit, hapus kategori dan event seminar.
  - Cek bukti pembayaran peserta dan ubah statusnya (Valid / Ditolak).
- Halaman Peserta:
  - Cari dan filter seminar berdasarkan judul atau kategori.
  - Daftar seminar (otomatis cek sisa kuota dan biar tidak daftar dua kali di event yang sama).
  - Dapat kode tiket otomatis setelah daftar.
  - Upload bukti transfer (format jpg/png) dan lihat status tiket.

## Relasi Tabel
- users ke pesertas (1 to 1)
- kategori_events ke events (1 to many)
- events ke pendaftarans (1 to many)
- pesertas ke pendaftarans (1 to many)
- pendaftarans ke pembayarans (1 to 1)

## Akun untuk Testing (Seeder)
Admin:
- Email: admin@seminarku.test
- Password: password123

Peserta:
- Email: peserta@seminarku.test
- Password: password123

## Cara Jalanin di Lokal
1. Clone atau download project ini, lalu masuk ke foldernya lewat terminal.
2. Jalankan `composer install`.
3. Copy file `.env.example` terus rename jadi `.env`, jangan lupa sesuaikan nama database MySQL-nya.
4. Jalankan perintah ini di terminal secara berurutan:

php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve

## Keamanan Aplikasi yang Diterapkan
- **CSRF Protection:** Pakai `@csrf` di setiap form (login, register, CRUD, pendaftaran, upload bukti, logout) supaya tidak ada request palsu dari luar.
- **Password Hashing:** Password di-hash pakai `Hash::make()` di `AuthController` saat register dan seeder.
- **XSS Prevention:** Output data di Blade pakai `{{ }}` yang otomatis di-escape oleh Laravel.
- **SQL Injection Prevention:** Semua query database pakai Eloquent ORM / parameter binding, bukan query mentah yang digabung manual.
- **Mass Assignment & Rate Limiting:** Setiap model pakai `$fillable`, dan route `/login` dipasang `middleware('throttle:5,1')` biar tidak bisa di-brute force.

## Catatan Debugging (Masalah & Perbaikan)
1. **Gagal commit Git di Tugas 1**
   - Gejala: Saat jalanin `git commit`, muncul pesan `Untracked files` dan commit batal.
   - Penyebab: File baru belum masuk staging area karena lupa jalanin `git add .`.
   - Perbaikan: Menjalankan `git add .` terlebih dahulu sebelum `git commit -m "..."`.

2. **Error `Call to undefined method AuthController::showLogin()`**
   - Gejala: Saat buka `/login`, muncul halaman error Internal Server Error.
   - Penyebab: File `app/Http/Controllers/AuthController.php` masih kosong / belum tersimpan (`Ctrl + S`).
   - Perbaikan: Mengisi lengkap method `showLogin`, `login`, `showRegister`, `register`, dan `logout`, lalu menyimpan file.

3. **Halaman `/peserta/events` blank putih**
   - Gejala: Setelah login sebagai peserta dan buka menu Daftar Seminar, layar cuma putih polos.
   - Penyebab: File `resources/views/peserta/events/index.blade.php` belum terisi kode view Blade.
   - Perbaikan: Mengisi file view dengan `@extends('layouts.app')` dan `@section('content')` lengkap dengan daftar event.