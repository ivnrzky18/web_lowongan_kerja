@extends('layouts.app')

@section('content')
<div class="container" style="margin-top: 80px; max-width:600px;">
    <h3 style="color:#38bdf8;">Edit Lamaran</h3>

    <form action="{{ route('lamaran.update', $lamaran->id) }}" method="POST">
        @csrf

        <label>Nama Lowongan</label>
        <input type="text" name="nama_lowongan" class="form-control mb-2" value="{{ $lamaran->nama_lowongan }}" required>

        <label>Nama</label>
        <input type="text" name="nama" class="form-control mb-2" value="{{ $lamaran->nama }}" required>

        <label>Email</label>
        <input type="email" name="email" class="form-control mb-2" value="{{ $lamaran->email }}" required>

        <label>No HP</label>
        <input type="text" name="no_hp" class="form-control mb-2" value="{{ $lamaran->no_hp }}" required>

        <label>Deskripsi</label>
        <textarea name="deskripsi" class="form-control mb-3">{{ $lamaran->deskripsi }}</textarea>

        <button class="btn btn-success w-100">Update</button>
    </form>
</div>
@endsection
