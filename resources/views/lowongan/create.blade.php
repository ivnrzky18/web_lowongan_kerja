@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Tambah Lowongan</h2>

    <form action="{{ route('lowongan.store') }}" method="POST">
        @csrf

        <label>Judul</label>
        <input type="text" name="judul" class="form-control" required>

        <label>Perusahaan</label>
        <input type="text" name="perusahaan" class="form-control" required>

        <label>Lokasi</label>
        <input type="text" name="lokasi" class="form-control" required>

        <label>Tipe Pekerjaan</label>
        <select name="tipe_pekerjaan" class="form-control" required>
            <option>Full Time</option>
            <option>Part Time</option>
            <option>Internship</option>
            <option>Freelance</option>
        </select>

        <label>Deskripsi</label>
        <textarea name="deskripsi" class="form-control" required></textarea>

        <label>Kualifikasi</label>
        <textarea name="kualifikasi" class="form-control"></textarea>

        <label>Gaji</label>
        <input type="text" name="gaji" class="form-control">

        <label>Deadline</label>
        <input type="date" name="deadline" class="form-control">

        <button class="btn btn-primary mt-3">Simpan</button>
    </form>
</div>
@endsection
