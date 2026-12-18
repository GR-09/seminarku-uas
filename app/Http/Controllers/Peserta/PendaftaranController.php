<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use App\Models\KategoriEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PendaftaranController extends Controller
{
    
// Daftar event yang tersedia untuk peserta (+ search & filter kategori)
    public function listEvents(Request $request)
    {
        $query = Event::with(['kategoriEvent', 'pendaftarans'])
            ->where('status', 'buka');

        if ($request->filled('search')) {
            $query->where('judul', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('kategori')) {
            $query->where('kategori_event_id', $request->kategori);
        }

        $events = $query->latest()->paginate(9)->withQueryString();
        $kategoris = KategoriEvent::orderBy('nama_kategori')->get();

        return view('peserta.events.index', compact('events', 'kategoris'));
    }

    // Proses pendaftaran event oleh peserta
    public function daftar(Event $event)
    {
        $peserta = auth()->user()->peserta;

        if (!$peserta) {
            return back()->with('error', 'Profil peserta tidak ditemukan.');
        }

        if ($event->status !== 'buka') {
            return back()->with('error', 'Pendaftaran untuk event ini sudah ditutup.');
        }

        // Cek apakah sudah pernah daftar (cegah duplikat)
        $sudahDaftar = Pendaftaran::where('event_id', $event->id)
            ->where('peserta_id', $peserta->id)
            ->exists();

        if ($sudahDaftar) {
            return back()->with('error', 'Anda sudah terdaftar di event ini.');
        }

        // Cek sisa kuota (pendaftar yang tidak batal)
        $terisi = Pendaftaran::where('event_id', $event->id)
            ->where('status', '!=', 'batal')
            ->count();

        if ($terisi >= $event->kuota) {
            return back()->with('error', 'Maaf, kuota event ini sudah penuh.');
        }

        DB::transaction(function () use ($event, $peserta) {
            $kodeTiket = 'SMN-' . date('Y') . '-' . strtoupper(Str::random(6));
            $isGratis = $event->harga == 0;

            $pendaftaran = Pendaftaran::create([
                'event_id' => $event->id,
                'peserta_id' => $peserta->id,
                'kode_tiket' => $kodeTiket,
                'status' => $isGratis ? 'terkonfirmasi' : 'menunggu',
                'tanggal_daftar' => now(),
            ]);

            Pembayaran::create([
                'pendaftaran_id' => $pendaftaran->id,
                'jumlah_bayar' => $event->harga,
                'bukti_pembayaran' => null,
                'status_verifikasi' => $isGratis ? 'valid' : 'menunggu',
                'tanggal_bayar' => $isGratis ? now() : null,
            ]);
        });

        return redirect()->route('peserta.pendaftarans.index')
            ->with('success', 'Berhasil mendaftar! Kode tiket Anda sudah dibuat.');
    }

    // Halaman "Tiket Saya" milik peserta
    public function index()
    {
        $peserta = auth()->user()->peserta;

        $pendaftarans = Pendaftaran::with(['event.kategoriEvent', 'pembayaran'])
            ->where('peserta_id', $peserta->id)
            ->latest()
            ->paginate(10);

        return view('peserta.pendaftarans.index', compact('pendaftarans'));
    }

    // Upload bukti pembayaran oleh peserta
    public function uploadBukti(Request $request, Pendaftaran $pendaftaran)
    {
        // Pastikan hanya pemilik tiket yang bisa upload
        if ($pendaftaran->peserta_id !== auth()->user()->peserta->id) {
            abort(403, 'Akses ditolak.');
        }

        $request->validate([
            'bukti_pembayaran' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $path = $request->file('bukti_pembayaran')->store('bukti_pembayaran', 'public');

        $pendaftaran->pembayaran->update([
            'bukti_pembayaran' => $path,
            'status_verifikasi' => 'menunggu',
            'tanggal_bayar' => now(),
        ]);

        return back()->with('success', 'Bukti pembayaran berhasil diunggah. Menunggu verifikasi admin.');
    }

    // Halaman Verifikasi Pendaftaran & Pembayaran (Admin)
    public function adminIndex()
    {
        $pendaftarans = Pendaftaran::with(['event', 'peserta', 'pembayaran'])
            ->latest()
            ->paginate(10);

        return view('admin.pendaftarans.index', compact('pendaftarans'));
    }

    // Proses verifikasi pembayaran oleh Admin
    public function verifikasi(Request $request, Pembayaran $pembayaran)
    {
        $validated = $request->validate([
            'status_verifikasi' => ['required', 'in:valid,ditolak'],
        ]);

        DB::transaction(function () use ($pembayaran, $validated) {
            $pembayaran->update([
                'status_verifikasi' => $validated['status_verifikasi'],
            ]);

            $pembayaran->pendaftaran->update([
                'status' => $validated['status_verifikasi'] === 'valid' ? 'terkonfirmasi' : 'batal',
            ]);
        });

        return back()->with('success', 'Status pembayaran berhasil diperbarui.');
    }
}