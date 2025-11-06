@extends('layouts.app')

@section('content')
<div class="container py-5 text-light">
    <h3 class="text-info fw-bold mb-4">Edit Artikel</h3>

    <form action="{{ route('artikel.update', $artikel->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">Judul</label>
            <input type="text" name="judul" value="{{ $artikel->judul }}" class="form-control bg-dark text-light border-info" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Isi</label>
            <textarea name="isi" rows="6" class="form-control bg-dark text-light border-info" required>{{ $artikel->isi }}</textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Penulis</label>
            <input type="text" name="penulis" value="{{ $artikel->penulis }}" class="form-control bg-dark text-light border-info">
        </div>
        <div class="mb-3">
            <label class="form-label">Tanggal</label>
            <input type="date" name="tanggal" value="{{ $artikel->tanggal }}" class="form-control bg-dark text-light border-info">
        </div>

        <button type="submit" class="btn btn-info text-dark fw-semibold">Update</button>
        <a href="{{ route('artikel.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
