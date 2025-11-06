@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="card bg-dark text-light shadow-lg p-4">
        <h3 class="text-info fw-bold mb-4">Edit Jadwal Mentor</h3>

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Oops!</strong> Ada kesalahan input.<br><br>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('jadwalmentor.update', $jadwalmentor->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Mentor</label>
                <input type="text" name="nama_mentor" class="form-control bg-dark text-light border-info" value="{{ $jadwalmentor->nama_mentor }}">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Jadwal Mentor</label>
                <input type="text" name="jadwal_mentor" class="form-control bg-dark text-light border-info" value="{{ $jadwalmentor->jadwal_mentor }}">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Nomor HP</label>
                <input type="text" name="nomor_hp" class="form-control bg-dark text-light border-info" value="{{ $jadwalmentor->nomor_hp }}">
            </div>

            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('jadwalmentor.index') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-warning text-dark fw-semibold">Update</button>
            </div>
        </form>
    </div>
</div>
@endsection
