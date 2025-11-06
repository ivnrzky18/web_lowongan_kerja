@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2 class="text-info text-center mb-4 fw-bold">📘 Daftar Pelatihan</h2>

    <a href="{{ route('pelatihan.create') }}" class="btn btn-custom mb-4">+ Tambah Pelatihan</a>

    @if(session('success'))
        <div class="alert alert-success text-dark fw-semibold">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-dark table-striped table-hover align-middle rounded-3 overflow-hidden shadow-lg">
            <thead class="table-primary text-dark">
                <tr>
                    <th>No</th>
                    <th>Nama Pelatihan</th>
                    <th>Trainer</th>
                    <th>Tanggal</th>
                    <th>Kapasitas</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th>Tempat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pelatihans as $index => $p)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $p->nama_pelatihan }}</td>
                        <td>{{ $p->trainer ?? '-' }}</td>
                        <td>
                            {{ $p->tanggal_mulai ? \Carbon\Carbon::parse($p->tanggal_mulai)->format('d M Y') : '-' }}
                            -
                            {{ $p->tanggal_selesai ? \Carbon\Carbon::parse($p->tanggal_selesai)->format('d M Y') : '-' }}
                        </td>
                        <td>{{ $p->kapasitas }}</td>
                        <td>Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge {{ $p->status == 'published' ? 'bg-success' : 'bg-secondary' }}">
                                {{ ucfirst($p->status) }}
                            </span>
                        </td>
                        <td>{{ $p->tempat ?? '-' }}</td>
                        <td>
                            <a href="{{ route('pelatihan.edit', $p->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('pelatihan.destroy', $p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus pelatihan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center text-secondary py-4">Belum ada pelatihan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
