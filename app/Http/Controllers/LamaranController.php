<?php

namespace App\Http\Controllers;

use App\Models\Lamaran;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LamaranController extends Controller
{
    public function index()
    {
        $lamaran = Lamaran::all();
        return view('lamaran.index', compact('lamaran'));
    }

    public function create()
    {
        return view('lamaran.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lowongan' => 'required',
            'nama' => 'required',
            'email' => 'required',
            'no_hp' => 'required',
            'cv' => 'required|mimes:pdf,doc,docx|max:2048',
        ]);

        $cv = $request->cv->store('cv');

        Lamaran::create([
            'nama_lowongan' => $request->nama_lowongan,
            'nama' => $request->nama,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
            'cv' => $cv,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('lamaran.index')->with('success', 'Lamaran berhasil dikirim!');
    }

    public function edit($id)
    {
        $lamaran = Lamaran::findOrFail($id);
        return view('lamaran.edit', compact('lamaran'));
    }

      public function cetakLamaran()
{
    $lamarans = Lamaran::orderBy('nama_lowongan')->get();

    $data = [
        'title'    => 'Cetak Data',
        'lamarans' => $lamarans,
    ];

    $pdf = Pdf::loadView('pdf.cetak-lamaran', $data)
              ->setPaper('A4', 'portrait');

    return response()->streamDownload(
        fn() => print($pdf->output()),
        'data_lamaran_' . now()->format('Ymd_His') . '.pdf'
    );
}

    public function update(Request $request, $id)
    {
        $lamaran = Lamaran::findOrFail($id);
        $lamaran->update($request->all());
        return redirect()->route('lamaran.index')->with('success', 'Lamaran berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Lamaran::destroy($id);
        return redirect()->route('lamaran.index')->with('success', 'Lamaran berhasil dihapus!');
    }
}
