@extends('layouts.app')

@section('content')
<div class="container" style="margin-top: 80px; max-width:600px;">
    <h3 style="color:#38bdf8;">Tambah Lamaran</h3>

    <form action="{{ route('lamaran.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label>Nama Lowongan</label>
        <input type="text" name="nama_lowongan" class="form-control mb-2" required>

        <label>Nama</label>
        <input type="text" name="nama" class="form-control mb-2" required>

        <label>Email</label>
        <input type="email" name="email" class="form-control mb-2" required>

        <label>No HP</label>
        <input type="text" name="no_hp" class="form-control mb-2" required>

        <label>Upload CV</label>
        <input type="file" name="cv" class="form-control mb-2" required>

        <label>Deskripsi</label>
        <textarea name="deskripsi" class="form-control mb-3"></textarea>

        <button class="btn btn-success w-100">Simpan</button>
    </form>
</div>
@endsection
