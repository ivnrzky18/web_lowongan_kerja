@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2 class="text-info text-center mb-4 fw-bold">✏️ Edit Pelatihan</h2>

    <form action="{{ route('pelatihan.update', $pelatihan->id) }}" method="POST" class="bg-dark p-4 rounded-4 shadow-lg">
        @csrf
        @method('PUT')

        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Nama Pelatihan</label>
                <input type="text" name="nama_pelatihan" class="form-control" value="{{ $pelatihan->nama_pelatihan }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Trainer</label>
                <input type="text" name="trainer" class="form-control" value="{{ $pelatihan->trainer }}">
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" class="form-control" value="{{ $pelatihan->tanggal_mulai }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" class="form-control" value="{{ $pelatihan->tanggal_selesai }}">
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-4">
                <label class="form-label">Kapasitas</label>
                <input type="number" name="kapasitas" class="form-control" value="{{ $pelatihan->kapasitas }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Harga (Rp)</label>
                <input type="number" name="harga" class="form-control" value="{{ $pelatihan->harga }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="published" {{ $pelatihan->status == 'published' ? 'selected' : '' }}>Published</option>
                    <option value="draft" {{ $pelatihan->status == 'draft' ? 'selected' : '' }}>Draft</option>
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Tempat</label>
            <input type="text" name="tempat" class="form-control" value="{{ $pelatihan->tempat }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="4">{{ $pelatihan->deskripsi }}</textarea>
        </div>

        <button type="submit" class="btn btn-custom">Update</button>
        <a href="{{ route('pelatihan.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
