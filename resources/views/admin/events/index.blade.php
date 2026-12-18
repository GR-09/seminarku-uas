@extends('layouts.app')

@section('title', 'Kelola Event')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Kelola Event Seminar</h4>
    <a href="{{ route('admin.events.create') }}" class="btn btn-primary btn-sm">+ Tambah Event</a>
</div>

<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <table class="table table-bordered table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th width="50">No</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Tanggal</th>
                    <th>Lokasi</th>
                    <th>Kuota</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($events as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->judul }}</td>
                    <td>{{ $item->kategoriEvent->nama_kategori }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal_event)->format('d M Y H:i') }}</td>
                    <td>{{ $item->lokasi }}</td>
                    <td>{{ $item->kuota }}</td>
                    <td>{{ $item->harga == 0 ? 'Gratis' : 'Rp ' . number_format($item->harga, 0, ',', '.') }}</td>
                    <td>
                        <span class="badge bg-{{ $item->status === 'buka' ? 'success' : 'secondary' }}">
                            {{ ucfirst($item->status) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.events.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('admin.events.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus event ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center text-muted">Belum ada data event.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-3">
            {{ $events->links() }}
        </div>
    </div>
</div>
@endsection