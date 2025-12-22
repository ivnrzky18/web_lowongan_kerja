@extends('layouts.app')

@section('content')
<style>
    .card {
        background: #1b2635;
        padding: 30px;
        border-radius: 12px;
    }

    h2 {
        color: #38bdf8;
        font-weight: 700;
        margin: 0;
    }

    .table thead {
        background: #d9f5ff;
        color: #000;
        font-weight: 700;
        text-transform: uppercase;
    }

    .btn-tambah, .btn-cetak {
        padding: 8px 18px;
        border-radius: 8px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: 0.2s;
        border: none;
        text-decoration: none;
    }

    .btn-tambah {
        background: #38bdf8;
        color: #fff;
    }

    .btn-tambah:hover {
        background: #7dd3fc;
        transform: scale(1.05);
    }

    .btn-cetak {
        background: #ef4444;
        color: #fff;
    }

    .btn-cetak:hover {
        background: #f87171;
        transform: scale(1.05);
    }

    .btn-edit {
        background: #facc15;
        padding: 6px 12px;
        border-radius: 6px;
        color: #000;
        font-weight: 600;
        text-decoration: none;
        transition: .2s;
    }

    .btn-edit:hover {
        background: #fde047;
        transform: scale(1.05);
    }

    .btn-hapus {
        background: #ef4444;
        padding: 6px 12px;
        border-radius: 6px;
        color: #fff;
        font-weight: 600;
        text-decoration: none;
        transition: .2s;
    }

    .btn-hapus:hover {
        background: #f87171;
        transform: scale(1.05);
    }
</style>

<div class="container" style="margin-top: 80px;">
    <div class="card">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Data Lamaran</h2>

            <div class="d-flex gap-2">
                <a href="{{ route('lamaran.create') }}" class="btn-tambah">+ Tambah Lamaran</a>
                <a href="{{ route('cetak-lamaran') }}" class="btn-cetak">Cetak PDF</a>
            </div>
        </div>

        <table class="table table-bordered table-hover text-center align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Lowongan</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>No HP</th>
                    <th>CV</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($lamaran as $l)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $l->nama_lowongan }}</td>
                    <td>{{ $l->nama }}</td>
                    <td>{{ $l->email }}</td>
                    <td>{{ $l->no_hp }}</td>
                    <td>
                        <a href="{{ asset('storage/'.$l->cv) }}" target="_blank" style="color:#38bdf8;">
                            Lihat CV
                        </a>
                    </td>
                    <td>
                        <a href="{{ route('lamaran.edit', $l->id) }}" class="btn-edit">Edit</a>

                        <a href="{{ route('lamaran.delete', $l->id) }}"
                           class="btn-hapus"
                           onclick="return confirm('Hapus data ini?')">
                           Hapus
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-3">Belum ada data lamaran</td>
                </tr>
                @endforelse
            </tbody>

        </table>

    </div>
</div>
@endsection
