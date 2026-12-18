<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\KategoriEvent;
use App\Models\Event;
use App\Models\Peserta;
use App\Models\Pendaftaran;
use App\Models\Pembayaran;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun Admin
        User::create([
            'name' => 'Admin Panitia',
            'email' => 'admin@seminarku.test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // 2. Akun Peserta + Profil Peserta
        $userPeserta = User::create([
            'name' => 'Budi Santoso',
            'email' => 'peserta@seminarku.test',
            'password' => Hash::make('password123'),
            'role' => 'peserta',
        ]);

        $peserta = Peserta::create([
            'user_id' => $userPeserta->id,
            'nama_lengkap' => 'Budi Santoso',
            'email' => 'peserta@seminarku.test',
            'no_hp' => '081234567890',
            'instansi' => 'Universitas Pamulang',
        ]);

        // 3. Kategori Event
        $katTech = KategoriEvent::create([
            'nama_kategori' => 'Teknologi',
            'slug' => 'teknologi',
        ]);

        $katBisnis = KategoriEvent::create([
            'nama_kategori' => 'Bisnis & Karir',
            'slug' => 'bisnis-karir',
        ]);

        // 4. Event
        $event1 = Event::create([
            'kategori_event_id' => $katTech->id,
            'judul' => 'Workshop Laravel 12 untuk Pemula',
            'deskripsi' => 'Belajar membangun aplikasi web dan REST API dengan Laravel.',
            'tanggal_event' => now()->addDays(14),
            'lokasi' => 'Auditorium Kampus',
            'kuota' => 50,
            'harga' => 50000,
            'status' => 'buka',
        ]);

        Event::create([
            'kategori_event_id' => $katBisnis->id,
            'judul' => 'Seminar Persiapan Karir IT',
            'deskripsi' => 'Tips CV, interview teknis, dan membangun portofolio.',
            'tanggal_event' => now()->addDays(21),
            'lokasi' => 'Online via Zoom',
            'kuota' => 100,
            'harga' => 0,
            'status' => 'buka',
        ]);

        // 5. Contoh Pendaftaran & Pembayaran
        $pendaftaran = Pendaftaran::create([
            'event_id' => $event1->id,
            'peserta_id' => $peserta->id,
            'kode_tiket' => 'SMN-2026-0001',
            'status' => 'terkonfirmasi',
            'tanggal_daftar' => now(),
        ]);

        Pembayaran::create([
            'pendaftaran_id' => $pendaftaran->id,
            'jumlah_bayar' => 50000,
            'bukti_pembayaran' => null,
            'status_verifikasi' => 'valid',
            'tanggal_bayar' => now(),
        ]);
    }
}