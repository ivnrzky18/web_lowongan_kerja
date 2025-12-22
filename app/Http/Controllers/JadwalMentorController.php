<?php

namespace App\Http\Controllers;

use App\Models\JadwalMentor;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class JadwalMentorController extends Controller
{
    public function index()
    {
        $jadwal = JadwalMentor::all();
        return view('jadwalmentor.index', compact('jadwal'));
    }

    public function create()
    {
        return view('jadwalmentor.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_mentor' => 'required|string|max:255',
            'jadwal_mentor' => 'required|string|max:255',
            'nomor_hp' => 'required|string|max:20',
        ]);

        JadwalMentor::create($request->all());

        return redirect()->route('jadwalmentor.index')->with('success', 'Jadwal mentor berhasil ditambahkan!');
    }

     public function cetakJadwalMentor()
{
    $jadwal_mentors = JadwalMentor::orderBy('nama_mentor')->get();

    $data = [
        'title'    => 'Cetak Data',
        'jadwal_mentors' => $jadwal_mentors,
    ];

    $pdf = Pdf::loadView('pdf.cetak-jadwal', $data)
              ->setPaper('A4', 'portrait');

    return response()->streamDownload(
        fn() => print($pdf->output()),
        'data_jadwal_' . now()->format('Ymd_His') . '.pdf'
    );
}

    public function edit(JadwalMentor $jadwalmentor)
    {
        return view('jadwalmentor.edit', compact('jadwalmentor'));
    }

    public function update(Request $request, JadwalMentor $jadwalmentor)
    {
        $request->validate([
            'nama_mentor' => 'required|string|max:255',
            'jadwal_mentor' => 'required|string|max:255',
            'nomor_hp' => 'required|string|max:20',
        ]);

        $jadwalmentor->update($request->all());

        return redirect()->route('jadwalmentor.index')->with('success', 'Jadwal mentor berhasil diperbarui!');
    }

    public function destroy(JadwalMentor $jadwalmentor)
    {
        $jadwalmentor->delete();

        return redirect()->route('jadwalmentor.index')->with('success', 'Jadwal mentor berhasil dihapus!');
    }
}
