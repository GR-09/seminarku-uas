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
```bash
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve