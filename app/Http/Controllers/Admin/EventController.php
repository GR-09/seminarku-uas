<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\KategoriEvent;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::with('kategoriEvent')->latest()->paginate(10);
        return view('admin.events.index', compact('events'));
    }

    public function create()
    {
        $kategoris = KategoriEvent::orderBy('nama_kategori')->get();
        return view('admin.events.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $validated =$request->validate([
            'kategori_event_id' => ['required', 'exists:kategori_events,id'],
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'tanggal_event' => ['required', 'date'],
            'lokasi' => ['required', 'string', 'max:255'],
            'kuota' => ['required', 'integer', 'min:1'],
            'harga' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'in:buka,tutup'],
        ]);

        Event::create($validated);

        return redirect()->route('admin.events.index')->with('success', 'Event berhasil ditambahkan.');
    }

    public function edit(Event $event)
    {
        $kategoris = KategoriEvent::orderBy('nama_kategori')->get();
        return view('admin.events.edit', compact('event', 'kategoris'));
    }

    public function update(Request $request, Event$event)
    {
        $validated =$request->validate([
            'kategori_event_id' => ['required', 'exists:kategori_events,id'],
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'tanggal_event' => ['required', 'date'],
            'lokasi' => ['required', 'string', 'max:255'],
            'kuota' => ['required', 'integer', 'min:1'],
            'harga' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'in:buka,tutup'],
        ]);

        $event->update($validated);

        return redirect()->route('admin.events.index')->with('success', 'Event berhasil diperbarui.');
    }

    public function destroy(Event $event)
    {
        $event->delete();
        return redirect()->route('admin.events.index')->with('success', 'Event berhasil dihapus.');
    }
}