@extends('layouts.app')

@section('title', 'Verifikasi Pembayaran')

@section('content')
<h4 class="mb-3">Verifikasi Pendaftaran & Pembayaran</h4>

<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <table class="table table-bordered align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode Tiket</th>
                    <th>Peserta</th>
                    <th>Event</th>
                    <th>Bukti Bayar</th>
                    <th>Status</th>
                    <th width="180">Aksi Verifikasi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pendaftarans as $item)
                <tr>
                    <td><code>{{ $item->kode_tiket }}</code></td>
                    <td>
                        {{ $item->peserta->nama_lengkap }}<br>
                        <small class="text-muted">{{ $item->peserta->email }}</small>
                    </td>
                    <td>{{ $item->event->judul }}</td>
                    <td>
                        @if($item->pembayaran->jumlah_bayar == 0)
                            <span class="badge bg-info text-dark">Gratis</span>
                        @elseif($item->pembayaran->bukti_pembayaran)
                            <a href="{{ asset('storage/' . $item->pembayaran->bukti_pembayaran) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                Lihat Bukti
                            </a>
                        @else
                            <span class="text-muted small">Belum upload</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge bg-{{ $item->pembayaran->status_verifikasi === 'valid' ? 'success' : ($item->pembayaran->status_verifikasi === 'ditolak' ? 'danger' : 'warning text-dark') }}">
                            {{ ucfirst($item->pembayaran->status_verifikasi) }}
                        </span>
                    </td>
                    <td>
                        @if($item->pembayaran->status_verifikasi === 'menunggu' && $item->pembayaran->bukti_pembayaran)
                            <form action="{{ route('admin.pembayarans.verifikasi', $item->pembayaran->id) }}" method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="status_verifikasi" value="valid">
                                <button type="submit" class="btn btn-success btn-sm">Valid</button>
                            </form>
                            <form action="{{ route('admin.pembayarans.verifikasi', $item->pembayaran->id) }}" method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="status_verifikasi" value="ditolak">
                                <button type="submit" class="btn btn-danger btn-sm">Tolak</button>
                            </form>
                        @else
                            <span class="text-muted small">-</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">Belum ada data pendaftaran.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-3">
            {{ $pendaftarans->links() }}
        </div>
    </div>
</div>
@endsection