@extends('layouts.app')

@section('title', 'Kelola Kategori Event')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Kategori Event</h4>
    <a href="{{ route('admin.kategori.create') }}" class="btn btn-primary btn-sm">+ Tambah Kategori</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-bordered table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th width="60">No</th>
                    <th>Nama Kategori</th>
                    <th>Slug</th>
                    <th width="160">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kategoris as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->nama_kategori }}</td>
                    <td><code>{{ $item->slug }}</code></td>
                    <td>
                        <a href="{{ route('admin.kategori.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('admin.kategori.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus kategori ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-muted">Belum ada data kategori.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-3">
            {{ $kategoris->links() }}
        </div>
    </div>
</div>
@endsection