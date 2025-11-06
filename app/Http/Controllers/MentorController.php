<?php

namespace App\Http\Controllers;

use App\Models\Mentor;
use Illuminate\Http\Request;

class MentorController extends Controller
{
    public function index()
    {
        $mentors = Mentor::all();
        return view('mentor.index', compact('mentors'));
    }

    public function create()
    {
        return view('mentor.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'alamat' => 'required',
            'tanggal_lahir' => 'required|date',
            'nomor_hp' => 'required'
        ]);

        Mentor::create($request->all());
        return redirect()->route('mentor.index')->with('success', 'Data mentor berhasil ditambahkan!');
    }

    public function edit(Mentor $mentor)
    {
        return view('mentor.edit', compact('mentor'));
    }

    public function update(Request $request, Mentor $mentor)
    {
        $request->validate([
            'nama' => 'required',
            'alamat' => 'required',
            'tanggal_lahir' => 'required|date',
            'nomor_hp' => 'required'
        ]);

        $mentor->update($request->all());
        return redirect()->route('mentor.index')->with('success', 'Data mentor berhasil diperbarui!');
    }

    public function destroy(Mentor $mentor)
    {
        $mentor->delete();
        return redirect()->route('mentor.index')->with('success', 'Data mentor berhasil dihapus!');
    }
}
