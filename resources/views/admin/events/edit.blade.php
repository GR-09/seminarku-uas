@extends('layouts.app')

@section('title', 'Edit Event')

@section('content')
<div class="card shadow-sm" style="max-width: 700px;">
    <div class="card-header bg-white fw-bold">Edit Event Seminar</div>
    <div class="card-body">
        <form action="{{ route('admin.events.update', $event->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Kategori Event</label>
                <select name="kategori_event_id" class="form-select @error('kategori_event_id') is-invalid @enderror" required>
                    @foreach($kategoris as $kat)
                        <option value="{{ $kat->id }}" {{ old('kategori_event_id', $event->kategori_event_id) == $kat->id ? 'selected' : '' }}>
                            {{ $kat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
                @error('kategori_event_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Judul Event</label>
                <input type="text" name="judul" value="{{ old('judul', $event->judul) }}" class="form-control @error('judul') is-invalid @enderror" required>
                @error('judul') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" rows="3" class="form-control">{{ old('deskripsi', $event->deskripsi) }}</textarea>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal & Waktu</label>
                    <input type="datetime-local" name="tanggal_event" value="{{ old('tanggal_event', \Carbon\Carbon::parse($event->tanggal_event)->format('Y-m-d\TH:i')) }}" class="form-control @error('tanggal_event') is-invalid @enderror" required>
                    @error('tanggal_event') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Lokasi</label>
                    <input type="text" name="lokasi" value="{{ old('lokasi', $event->lokasi) }}" class="form-control @error('lokasi') is-invalid @enderror" required>
                    @error('lokasi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Kuota</label>
                    <input type="number" name="kuota" value="{{ old('kuota', $event->kuota) }}" min="1" class="form-control @error('kuota') is-invalid @enderror" required>
                    @error('kuota') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Harga (Rp)</label>
                    <input type="number" name="harga" value="{{ old('harga', $event->harga) }}" min="0" class="form-control @error('harga') is-invalid @enderror" required>
                    @error('harga') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="buka" {{ old('status', $event->status) == 'buka' ? 'selected' : '' }}>Buka</option>
                        <option value="tutup" {{ old('status', $event->status) == 'tutup' ? 'selected' : '' }}>Tutup</option>
                    </select>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('admin.events.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection