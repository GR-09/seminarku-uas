@extends('layouts.app')

@section('title', 'Daftar Seminar')

@section('content')
<h4 class="mb-3">Daftar Seminar Tersedia</h4>

<form action="{{ route('peserta.events.index') }}" method="GET" class="row g-2 mb-4">
    <div class="col-md-5">
        <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari judul seminar...">
    </div>
    <div class="col-md-4">
        <select name="kategori" class="form-select">
            <option value="">-- Semua Kategori --</option>
            @foreach($kategoris as $kat)
                <option value="{{ $kat->id }}" {{ request('kategori') == $kat->id ? 'selected' : '' }}>
                    {{ $kat->nama_kategori }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-primary w-100">Filter</button>
        <a href="{{ route('peserta.events.index') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

<div class="row">
    @forelse($events as $event)
        @php
            $terisi = $event->pendaftarans->where('status', '!=', 'batal')->count();
            $sisa = max(0, $event->kuota - $terisi);
        @endphp
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body d-flex flex-column">
                    <span class="badge bg-info text-dark mb-2 align-self-start">
                        {{ $event->kategoriEvent->nama_kategori }}
                    </span>
                    <h5 class="card-title">{{ $event->judul }}</h5>
                    <p class="card-text text-muted small flex-grow-1">
                        {{ $event->deskripsi ?? 'Tidak ada deskripsi tambahan.' }}
                    </p>
                    <ul class="list-unstyled small mb-3">
                        <li><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($event->tanggal_event)->format('d M Y, H:i') }}</li>
                        <li><strong>Lokasi:</strong> {{ $event->lokasi }}</li>
                        <li><strong>Harga:</strong> {{ $event->harga == 0 ? 'Gratis' : 'Rp ' . number_format($event->harga, 0, ',', '.') }}</li>
                        <li><strong>Sisa Kuota:</strong> {{ $sisa }} / {{ $event->kuota }}</li>
                    </ul>
                    <form action="{{ route('peserta.events.daftar', $event->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-primary w-100" {{ $sisa <= 0 ? 'disabled' : '' }}>
                            {{ $sisa <= 0 ? 'Kuota Penuh' : 'Daftar Sekarang' }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info">Belum ada event seminar yang dibuka saat ini.</div>
        </div>
    @endforelse
</div>

<div class="mt-2">
    {{ $events->links() }}
</div>
@endsection