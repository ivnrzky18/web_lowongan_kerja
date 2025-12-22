@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="card bg-dark text-light shadow-lg p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold text-info mb-0">Jadwal Mentor</h3>
            <a href="{{ route('jadwalmentor.create') }}" class="btn btn-info fw-semibold text-dark shadow-sm">
                + Tambah Jadwal
            </a>
              <a href="{{ route('cetak-jadwal') }}" class="btn btn-danger fw-semibold text-light shadow-sm">
                Cetak PDF
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success text-dark">
                {{ session('success') }}
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-dark table-striped align-middle">
                <thead class="table-info text-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Mentor</th>
                        <th>Jadwal Mentor</th>
                        <th>Nomor HP</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jadwal as $j)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $j->nama_mentor }}</td>
                        <td>{{ $j->jadwal_mentor }}</td>
                        <td>{{ $j->nomor_hp }}</td>
                        <td class="text-center">
                            <a href="{{ route('jadwalmentor.edit', $j->id) }}" class="btn btn-sm btn-warning me-1">Edit</a>
                            <form action="{{ route('jadwalmentor.destroy', $j->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-secondary py-4">Belum ada jadwal mentor</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
