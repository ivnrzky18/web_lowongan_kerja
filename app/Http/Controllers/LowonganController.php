<?php

namespace App\Http\Controllers;

use App\Models\LowonganModel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LowonganController extends Controller
{
    public function index()
    {
        $lowongan = LowonganModel::orderBy('created_at', 'desc')->get();
        return view('lowongan.index', compact('lowongan'));
    }

    public function create()
    {
        return view('lowongan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'perusahaan' => 'required',
            'lokasi' => 'required',
            'tipe_pekerjaan' => 'required',
            'deskripsi' => 'required'
        ]);

        LowonganModel::create($request->all());

        return redirect()->route('lowongan.index')->with('success', 'Lowongan berhasil ditambahkan!');
    }

      public function cetakLowongan()
{
    $lowongan_models = LowonganModel::orderBy('judul')->get();

    $data = [
        'title'    => 'Cetak Data',
        'lowongan_models' => $lowongan_models,
    ];

    $pdf = Pdf::loadView('pdf.cetak-lowongan', $data)
              ->setPaper('A4', 'portrait');

    return response()->streamDownload(
        fn() => print($pdf->output()),
        'data_lowongan_' . now()->format('Ymd_His') . '.pdf'
    );
}

    public function edit($id)
    {
        $lowongan = LowonganModel::findOrFail($id);
        return view('lowongan.edit', compact('lowongan'));
    }

    public function update(Request $request, $id)
    {
        $lowongan = LowonganModel::findOrFail($id);
        $lowongan->update($request->all());

        return redirect()->route('lowongan.index')->with('success', 'Lowongan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        LowonganModel::destroy($id);
        return redirect()->route('lowongan.index')->with('success', 'Lowongan berhasil dihapus!');
    }
}
