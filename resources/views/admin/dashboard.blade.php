@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<h4 class="mb-4">Dashboard Admin (Panitia)</h4>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card text-white bg-primary shadow-sm h-100">
            <div class="card-body">
                <h6 class="card-title mb-1">Total Event</h6>
                <h2 class="mb-0 fw-bold">{{ $totalEvent }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success shadow-sm h-100">
            <div class="card-body">
                <h6 class="card-title mb-1">Total Peserta</h6>
                <h2 class="mb-0 fw-bold">{{ $totalPeserta }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning shadow-sm h-100">
            <div class="card-body text-dark">
                <h6 class="card-title mb-1">Total Pendaftaran</h6>
                <h2 class="mb-0 fw-bold">{{ $totalPendaftaran }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-info shadow-sm h-100">
            <div class="card-body text-dark">
                <h6 class="card-title mb-1">Pendapatan Valid</h6>
                <h4 class="mb-0 fw-bold">Rp {{ number_format($pendapatanValid, 0, ',', '.') }}</h4>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm p-4">
    <p class="mb-0">Selamat datang, <strong>{{ auth()->user()->name }}</strong>. Silakan gunakan menu navigasi di atas untuk mengelola <strong>Kategori</strong>, <strong>Event</strong>, dan <strong>Verifikasi Pembayaran</strong>.</p>
</div>
@endsection