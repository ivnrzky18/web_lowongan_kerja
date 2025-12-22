@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="card bg-dark text-light shadow-lg p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold text-info mb-0">Data Mentor</h3>
            <a href="{{ route('mentor.create') }}" class="btn btn-info fw-semibold text-dark shadow-sm">
                + Tambah Mentor
            </a>
                        <a href="{{ route('cetak-mentor') }}" class="btn btn-danger fw-semibold text-light shadow-sm">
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
                        <th scope="col">No</th>
                        <th scope="col">Nama</th>
                        <th scope="col">Alamat</th>
                        <th scope="col">Tanggal Lahir</th>
                        <th scope="col">Nomor HP</th>
                        <th scope="col" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mentors as $mentor)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $mentor->nama }}</td>
                        <td>{{ $mentor->alamat }}</td>
                        <td>{{ $mentor->tanggal_lahir }}</td>
                        <td>{{ $mentor->nomor_hp }}</td>
                        <td class="text-center">
                            <a href="{{ route('mentor.edit', $mentor->id) }}" class="btn btn-sm btn-warning me-1">Edit</a>
                            <form action="{{ route('mentor.destroy', $mentor->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-secondary py-4">Belum ada data mentor</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
