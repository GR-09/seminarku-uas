@extends('layouts.app')

@section('title', 'Dashboard Peserta')

@section('content')
<div class="card shadow-sm p-4">
    <h3>Dashboard Peserta</h3>
    <p class="mb-0">Selamat datang, <strong>{{ auth()->user()->name }}</strong>. Silakan gunakan menu <strong>Daftar Seminar</strong> untuk memilih event atau <strong>Tiket Saya</strong> untuk melihat status pendaftaran.</p>
</div>
@endsection