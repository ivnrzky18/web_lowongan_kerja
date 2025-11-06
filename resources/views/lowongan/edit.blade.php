@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Edit Lowongan</h2>

    <form action="{{ route('lowongan.update', $lowongan->id) }}" method="POST">
        @csrf @method('PUT')

        <input type="text" name="judul" value="{{ $lowongan->judul }}" class="form-control" required>
        <input type="text" name="perusahaan" value="{{ $lowongan->perusahaan }}" class="form-control" required>
        <input type="text" name="lokasi" value="{{ $lowongan->lokasi }}" class="form-control" required>
        
        <select name="tipe_pekerjaan" class="form-control">
            <option {{ $lowongan->tipe_pekerjaan == 'Full Time' ? 'selected' : '' }}>Full Time</option>
            <option {{ $lowongan->tipe_pekerjaan == 'Part Time' ? 'selected' : '' }}>Part Time</option>
            <option {{ $lowongan->tipe_pekerjaan == 'Internship' ? 'selected' : '' }}>Internship</option>
            <option {{ $lowongan->tipe_pekerjaan == 'Freelance' ? 'selected' : '' }}>Freelance</option>
        </select>

        <textarea name="deskripsi" class="form-control">{{ $lowongan->deskripsi }}</textarea>
        <textarea name="kualifikasi" class="form-control">{{ $lowongan->kualifikasi }}</textarea>
        <input type="text" name="gaji" value="{{ $lowongan->gaji }}" class="form-control">
        <input type="date" name="deadline" value="{{ $lowongan->deadline }}" class="form-control">

        <button class="btn btn-success mt-3">Update</button>
    </form>
</div>
@endsection
