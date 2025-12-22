@extends('layouts.app')

@section('content')
<style>
    .table-container {
        background-color: #1e293b;
        padding: 25px;
        border-radius: 10px;
        margin-top: 80px;
        box-shadow: 0 0 12px rgba(0,0,0,0.4);
    }

    .table thead {
        background-color: #bae6fd;
        color: #0f172a;
        font-weight: 600;
    }

    .table tbody tr {
        background-color: #334155;
        color: #e2e8f0;
    }

    h2 {
        color: #38bdf8;
        font-weight: 700;
        margin-bottom: 20px;
    }

    .btn-add {
        background-color: #38bdf8;
        border: none;
        color: #0f172a;
        font-weight: 600;
        border-radius: 6px;
        padding: 8px 14px;
        float: right;
        margin-bottom: 12px;
        transition: .3s;
    }

    .btn-add, .btn-danger {
    font-weight: 600;
    padding: 8px 16px;
    border-radius: 6px;
}

.d-flex.gap-2 > a {
    display: flex;
    align-items: center;
}


    .btn-add:hover {
        background-color: #7dd3fc;
        transform: scale(1.05);
    }
</style>

<div class="container table-container">

    <h2>Data Lowongan</h2>

   <div class="d-flex justify-content-end gap-2 mb-3">
    <a href="{{ route('lowongan.create') }}" class="btn btn-add d-flex align-items-center">
        + Tambah Lowongan
    </a>

    <a href="{{ route('cetak-lowongan') }}" class="btn btn-danger d-flex align-items-center">
        Cetak PDF
    </a>
</div>


    @if(session('success'))
        <div class="alert alert-success mt-2">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered text-center align-middle">
        <thead>
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Perusahaan</th>
                <th>Lokasi</th>
                <th>Tipe Pekerjaan</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($lowongan as $l)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $l->judul }}</td>
                <td>{{ $l->perusahaan }}</td>
                <td>{{ $l->lokasi }}</td>
                <td>{{ $l->tipe_pekerjaan }}</td>
                <td>
                    <a href="{{ route('lowongan.edit', $l->id) }}" class="btn btn-warning btn-sm">Edit</a>

                    <form action="{{ route('lowongan.destroy', $l->id) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6">Belum ada data lowongan</td>
            </tr>
            @endforelse
        </tbody>
    </table>

</div>
@endsection
