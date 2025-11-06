@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="text-info fw-bold mb-4">Edit Data Mentor</h2>

    <form action="{{ route('mentor.update', $mentor->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="nama" class="form-control" value="{{ $mentor->nama }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Alamat</label>
            <textarea name="alamat" class="form-control" required>{{ $mentor->alamat }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" class="form-control" value="{{ $mentor->tanggal_lahir }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Nomor HP</label>
            <input type="text" name="nomor_hp" class="form-control" value="{{ $mentor->nomor_hp }}" required>
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('mentor.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
