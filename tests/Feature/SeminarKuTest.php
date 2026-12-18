<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\KategoriEvent;
use App\Models\Pendaftaran;
use App\Models\Peserta;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SeminarKuTest extends TestCase
{
    use RefreshDatabase;

    private function buatAdmin(): User
    {
        return User::create([
            'name' => 'Admin Test',
            'email' => 'admin@test.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);
    }

    private function buatPeserta(): User
    {
        $user = User::create([
            'name' => 'Peserta Test',
            'email' => 'peserta@test.com',
            'password' => Hash::make('password123'),
            'role' => 'peserta',
        ]);

        Peserta::create([
            'user_id' => $user->id,
            'nama_lengkap' => $user->name,
            'email' => $user->email,
        ]);

        return $user;
    }

    private function buatEvent(int $kuota = 10): Event
    {
        $kategori = KategoriEvent::create([
            'nama_kategori' => 'Teknologi',
            'slug' => 'teknologi',
        ]);

        return Event::create([
            'kategori_event_id' => $kategori->id,
            'judul' => 'Seminar Laravel Testing',
            'deskripsi' => 'Belajar automated test di Laravel.',
            'tanggal_event' => now()->addDays(7),
            'lokasi' => 'Aula Kampus',
            'kuota' => $kuota,
            'harga' => 0,
            'status' => 'buka',
        ]);
    }

    // 1. Test Login
    public function test_user_bisa_login_dan_redirect_sesuai_role(): void
    {
        $admin = $this->buatAdmin();

        $response = $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password123',
        ]);

        $response->assertRedirect('/admin/dashboard');
        $this->assertAuthenticatedAs($admin);
    }

    // 2. Test Otorisasi Role (403 Forbidden)
    public function test_peserta_tidak_bisa_akses_dashboard_admin(): void
    {
        $peserta = $this->buatPeserta();

        $response = $this->actingAs($peserta)->get('/admin/dashboard');

        $response->assertStatus(403);
    }

    // 3. Test CRUD Event oleh Admin
    public function test_admin_bisa_menambah_event_baru(): void
    {
        $admin = $this->buatAdmin();
        $kategori = KategoriEvent::create([
            'nama_kategori' => 'Bisnis',
            'slug' => 'bisnis',
        ]);

        $response = $this->actingAs($admin)->post('/admin/events', [
            'kategori_event_id' => $kategori->id,
            'judul' => 'Workshop Startup',
            'deskripsi' => 'Cara membangun startup dari nol.',
            'tanggal_event' => now()->addDays(10)->format('Y-m-d\TH:i'),
            'lokasi' => 'Zoom Meeting',
            'kuota' => 100,
            'harga' => 50000,
            'status' => 'buka',
        ]);

        $response->assertRedirect('/admin/events');
        $this->assertDatabaseHas('events', ['judul' => 'Workshop Startup']);
    }

    // 4. Test Endpoint API
    public function test_api_events_mengembalikan_json_valid(): void
    {
        $this->buatEvent();

        $response = $this->getJson('/api/v1/events');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'message',
                'data',
            ])
            ->assertJson(['success' => true]);
    }

    // 5. Test Aturan Bisnis (Pencegahan Pendaftaran Ganda)
    public function test_peserta_tidak_bisa_daftar_dua_kali_di_event_sama(): void
    {
        $peserta = $this->buatPeserta();
        $event = $this->buatEvent(10);

        // Daftar pertama (harus berhasil)
        $this->actingAs($peserta)->post("/peserta/events/{$event->id}/daftar")
            ->assertRedirect('/peserta/pendaftarans');

        // Daftar kedua (harus ditolak & jumlah pendaftaran tetap 1)
        $this->actingAs($peserta)->post("/peserta/events/{$event->id}/daftar")
            ->assertSessionHas('error');

        $this->assertEquals(1, Pendaftaran::where('event_id', $event->id)->count());
    }
}