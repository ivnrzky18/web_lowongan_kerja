@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2 class="text-info text-center mb-4 fw-bold">🧠 Tambah Pelatihan Baru</h2>

    <form action="{{ route('pelatihan.store') }}" method="POST" class="bg-dark p-4 rounded-4 shadow-lg">
        @csrf
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Nama Pelatihan</label>
                <input type="text" name="nama_pelatihan" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Trainer</label>
                <input type="text" name="trainer" class="form-control">
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label">Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" class="form-control">
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-4">
                <label class="form-label">Kapasitas</label>
                <input type="number" name="kapasitas" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">Harga (Rp)</label>
                <input type="number" name="harga" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="published">Published</option>
                    <option value="draft">Draft</option>
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Tempat</label>
            <input type="text" name="tempat" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="4"></textarea>
        </div>

        <button type="submit" class="btn btn-custom">Simpan</button>
        <a href="{{ route('pelatihan.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
