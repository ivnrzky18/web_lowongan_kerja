<?php

namespace App\Http\Controllers;

use App\Models\JadwalMentor;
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
