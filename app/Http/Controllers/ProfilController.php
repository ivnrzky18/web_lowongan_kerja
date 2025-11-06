<?php

namespace App\Http\Controllers;

use App\Models\Profil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfilController extends Controller
{
    public function index()
    {
        $profil = Profil::where('user_id', Auth::id())->first();

        return view('profil.index', compact('profil'));
    }

    public function create()
    {
        // kalau profil sudah ada, jangan buat lagi → arahkan ke edit
        $profil = Profil::where('user_id', Auth::id())->first();
        if ($profil) {
            return redirect()->route('profil.edit');
        }

        return view('profil.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'email'        => 'required|email',
            'no_hp'        => 'nullable|string|max:20',
            'alamat'       => 'nullable|string|max:255',
            'pekerjaan'    => 'nullable|string|max:100',
            'foto'         => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $data = $request->only(['nama_lengkap', 'email', 'no_hp', 'alamat', 'pekerjaan']);
        $data['user_id'] = Auth::id();

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('foto_profil', 'public');
        }

        Profil::create($data);

        return redirect()->route('profil.index')->with('success', 'Profil berhasil dibuat!');
    }

    public function edit()
    {
        $profil = Profil::where('user_id', Auth::id())->first();

        // kalau profil belum ada → arahkan ke create
        if (!$profil) {
            return redirect()->route('profil.create');
        }

        return view('profil.edit', compact('profil'));
    }

    public function update(Request $request)
    {
        $profil = Profil::where('user_id', Auth::id())->first();

        // kalau profil belum ada → arahkan ke create
        if (!$profil) {
            return redirect()->route('profil.create');
        }

        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'email'        => 'required|email',
            'no_hp'        => 'nullable|string|max:20',
            'alamat'       => 'nullable|string|max:255',
            'pekerjaan'    => 'nullable|string|max:100',
            'foto'         => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $data = $request->only(['nama_lengkap', 'email', 'no_hp', 'alamat', 'pekerjaan']);

        if ($request->hasFile('foto')) {
            if ($profil->foto && Storage::disk('public')->exists($profil->foto)) {
                Storage::disk('public')->delete($profil->foto);
            }
            $data['foto'] = $request->file('foto')->store('foto_profil', 'public');
        }

        $profil->update($data);

        return redirect()->route('profil.index')->with('success', 'Profil berhasil diperbarui!');
    }
}
