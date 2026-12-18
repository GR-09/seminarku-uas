<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\EventResource;
use App\Models\Event;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;

class EventApiController extends Controller
{
    // GET /api/v1/events (list + filter + pagination)
    public function index(Request $request)
    {
        $query = Event::with('kategoriEvent')->latest();

        if ($request->filled('search')) {
            $query->where('judul', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('kategori_event_id')) {
            $query->where('kategori_event_id', $request->kategori_event_id);
        }

        $events = $query->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Daftar event berhasil diambil.',
            'data' => EventResource::collection($events)->response()->getData(true),
        ], 200);
    }

    // GET /api/v1/events/{id}
    public function show($id)
    {
        $event = Event::with('kategoriEvent')->find($id);

        if (!$event) {
            return response()->json([
                'success' => false,
                'message' => 'Event tidak ditemukan.',
                'data' => null,
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail event berhasil diambil.',
            'data' => new EventResource($event),
        ], 200);
    }

    // POST /api/v1/events
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kategori_event_id' => ['required', 'exists:kategori_events,id'],
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'tanggal_event' => ['required', 'date'],
            'lokasi' => ['required', 'string', 'max:255'],
            'kuota' => ['required', 'integer', 'min:1'],
            'harga' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'in:buka,tutup'],
        ]);

        $event = Event::create($validated);
        $event->load('kategoriEvent');

        return response()->json([
            'success' => true,
            'message' => 'Event berhasil ditambahkan.',
            'data' => new EventResource($event),
        ], 201);
    }

    // PUT /api/v1/events/{id}
    public function update(Request $request, $id)
    {
        $event = Event::find($id);

        if (!$event) {
            return response()->json([
                'success' => false,
                'message' => 'Event tidak ditemukan.',
                'data' => null,
            ], 404);
        }

        $validated = $request->validate([
            'kategori_event_id' => ['sometimes', 'required', 'exists:kategori_events,id'],
            'judul' => ['sometimes', 'required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'tanggal_event' => ['sometimes', 'required', 'date'],
            'lokasi' => ['sometimes', 'required', 'string', 'max:255'],
            'kuota' => ['sometimes', 'required', 'integer', 'min:1'],
            'harga' => ['sometimes', 'required', 'integer', 'min:0'],
            'status' => ['sometimes', 'required', 'in:buka,tutup'],
        ]);

        $event->update($validated);
        $event->load('kategoriEvent');

        return response()->json([
            'success' => true,
            'message' => 'Event berhasil diperbarui.',
            'data' => new EventResource($event),
        ], 200);
    }

    // DELETE /api/v1/events/{id}
    public function destroy($id)
    {
        $event = Event::find($id);

        if (!$event) {
            return response()->json([
                'success' => false,
                'message' => 'Event tidak ditemukan.',
                'data' => null,
            ], 404);
        }

        $event->delete();

        return response()->json([
            'success' => true,
            'message' => 'Event berhasil dihapus.',
            'data' => null,
        ], 200);
    }

    // GET /api/v1/events/{id}/cek-kuota (endpoint aturan bisnis)
    public function cekKuota($id)
    {
        $event = Event::find($id);

        if (!$event) {
            return response()->json([
                'success' => false,
                'message' => 'Event tidak ditemukan.',
                'data' => null,
            ], 404);
        }

        $terisi = Pendaftaran::where('event_id', $event->id)
            ->where('status', '!=', 'batal')
            ->count();

        $sisa = max(0, $event->kuota - $terisi);
        $masihBuka = $event->status === 'buka' && $sisa > 0;

        return response()->json([
            'success' => true,
            'message' => 'Informasi kuota event berhasil diambil.',
            'data' => [
                'event_id' => $event->id,
                'judul' => $event->judul,
                'kuota_total' => $event->kuota,
                'terisi' => $terisi,
                'sisa_kuota' => $sisa,
                'bisa_daftar' => $masihBuka,
            ],
        ], 200);
    }
}