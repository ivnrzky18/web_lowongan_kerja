@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-info">Artikel</h3>
        <a href="{{ route('artikel.create') }}" class="btn btn-info text-dark fw-semibold">+ Tambah Artikel</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success text-dark">{{ session('success') }}</div>
    @endif

    <div class="row g-4">
        @forelse($artikels as $artikel)
        <div class="col-md-4">
            <div class="card bg-dark text-light shadow-lg h-100">
                <div class="card-body">
                    <h5 class="text-info">{{ $artikel->judul }}</h5>
                    <small class="text-secondary">Oleh {{ $artikel->penulis ?? 'Admin' }} | {{ $artikel->tanggal ?? now()->format('d M Y') }}</small>
                    <p class="mt-3 text-light" style="font-size: 0.95rem;">
                        {{ Str::limit($artikel->isi, 120) }}
                    </p>
                    <div class="mt-3">
                        <a href="{{ route('artikel.edit', $artikel->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('artikel.destroy', $artikel->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus artikel ini?')">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <p class="text-center text-secondary">Belum ada artikel.</p>
        @endforelse
    </div>
</div>
@endsection
