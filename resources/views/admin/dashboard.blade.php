@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="card shadow-sm p-4">
    <h3>Dashboard Admin (Panitia)</h3>
    <p class="mb-0">Selamat datang, <strong>{{ auth()->user()->name }}</strong>. Silakan gunakan menu navigasi di atas untuk mengelola Kategori, Event, dan Verifikasi Pembayaran.</p>
</div>
@endsection