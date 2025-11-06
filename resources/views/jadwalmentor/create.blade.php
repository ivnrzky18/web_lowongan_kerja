@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="card bg-dark text-light shadow-lg p-4">
        <h3 class="text-info fw-bold mb-4">Tambah Jadwal Mentor</h3>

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

        <form action="{{ route('jadwalmentor.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Mentor</label>
                <input type="text" name="nama_mentor" class="form-control bg-dark text-light border-info" placeholder="Masukkan nama mentor">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Jadwal Mentor</label>
                <input type="text" name="jadwal_mentor" class="form-control bg-dark text-light border-info" placeholder="Contoh: Senin & Rabu, 09.00–11.00">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Nomor HP</label>
                <input type="text" name="nomor_hp" class="form-control bg-dark text-light border-info" placeholder="Masukkan nomor HP">
            </div>

            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('jadwalmentor.index') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-info text-dark fw-semibold">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
