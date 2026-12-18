@extends('layouts.app')

@section('title', 'Tiket Saya')

@section('content')
<h4 class="mb-3">Tiket Saya</h4>

<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <table class="table table-bordered align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode Tiket</th>
                    <th>Event</th>
                    <th>Biaya</th>
                    <th>Status Tiket</th>
                    <th>Pembayaran</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pendaftarans as $item)
                <tr>
                    <td><code>{{ $item->kode_tiket }}</code></td>
                    <td>
                        <strong>{{ $item->event->judul }}</strong><br>
                        <small class="text-muted">{{ \Carbon\Carbon::parse($item->event->tanggal_event)->format('d M Y, H:i') }}</small>
                    </td>
                    <td>
                        {{ $item->pembayaran->jumlah_bayar == 0 ? 'Gratis' : 'Rp ' . number_format($item->pembayaran->jumlah_bayar, 0, ',', '.') }}
                    </td>
                    <td>
                        @if($item->status === 'terkonfirmasi')
                            <span class="badge bg-success">Terkonfirmasi</span>
                        @elseif($item->status === 'batal')
                            <span class="badge bg-danger">Batal</span>
                        @else
                            <span class="badge bg-warning text-dark">Menunggu</span>
                        @endif
                    </td>
                    <td>
                        @if($item->pembayaran->jumlah_bayar == 0)
                            <span class="text-success small">Event Gratis</span>
                        @elseif($item->pembayaran->bukti_pembayaran)
                            <a href="{{ asset('storage/' . $item->pembayaran->bukti_pembayaran) }}" target="_blank" class="btn btn-sm btn-outline-info">
                                Lihat Bukti
                            </a>
                            <div class="small mt-1">
                                Status: <strong>{{ ucfirst($item->pembayaran->status_verifikasi) }}</strong>
                            </div>
                        @else
                            <form action="{{ route('peserta.pendaftarans.bayar', $item->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="input-group input-group-sm">
                                    <input type="file" name="bukti_pembayaran" class="form-control" accept="image/*" required>
                                    <button type="submit" class="btn btn-primary">Upload</button>
                                </div>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">Belum ada tiket pendaftaran. Silakan pilih di menu Daftar Seminar.</td>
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