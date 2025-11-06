@extends('layouts.app')

@section('content')
<style>
    body {
        background: radial-gradient(circle at top, #020617, #000);
        color: white;
        font-family: 'Poppins', sans-serif;
    }

    .edit-container {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: 90vh;
        text-align: center;
    }

    .edit-card {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(15px);
        border-radius: 25px;
        padding: 40px;
        width: 420px;
        box-shadow: 0 0 40px rgba(0, 255, 255, 0.15);
        transition: all 0.4s ease;
    }

    .edit-card:hover {
        box-shadow: 0 0 60px rgba(0, 255, 255, 0.3);
    }

    .edit-card h2 {
        font-size: 1.8rem;
        margin-bottom: 25px;
        font-weight: 600;
        color: #00e0ff;
        text-shadow: 0 0 10px #00e0ff;
    }

    .profile-photo-preview {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #00e0ff;
        margin-bottom: 20px;
        box-shadow: 0 0 20px rgba(0, 255, 255, 0.4);
        transition: all 0.3s ease;
    }

    .profile-photo-preview:hover {
        transform: scale(1.05);
        box-shadow: 0 0 30px rgba(0, 255, 255, 0.7);
    }

    .form-group {
        margin-bottom: 18px;
        text-align: left;
        width: 100%;
    }

    label {
        display: block;
        font-size: 0.9rem;
        color: #9ee8ff;
        margin-bottom: 5px;
    }

    input, textarea {
        width: 100%;
        padding: 10px 14px;
        border: none;
        border-radius: 10px;
        outline: none;
        font-size: 0.95rem;
        background: rgba(255, 255, 255, 0.1);
        color: white;
        transition: all 0.3s ease;
    }

    input:focus, textarea:focus {
        background: rgba(255, 255, 255, 0.2);
        box-shadow: 0 0 10px #00e0ff;
    }

    .btn-glow {
        background: linear-gradient(90deg, #00e0ff, #0077ff);
        border: none;
        border-radius: 10px;
        padding: 12px 30px;
        font-size: 1rem;
        font-weight: 600;
        color: white;
        cursor: pointer;
        margin-top: 15px;
        transition: all 0.4s ease;
        width: 100%;
        box-shadow: 0 0 15px rgba(0, 224, 255, 0.4);
    }

    .btn-glow:hover {
        background: linear-gradient(90deg, #00baff, #005eff);
        box-shadow: 0 0 30px rgba(0, 224, 255, 0.7);
        transform: scale(1.03);
    }

    .back-link {
        margin-top: 15px;
        display: inline-block;
        color: #00e0ff;
        text-decoration: none;
        font-size: 0.9rem;
        transition: all 0.3s ease;
    }

    .back-link:hover {
        text-shadow: 0 0 10px #00e0ff;
    }
</style>

<div class="edit-container">
    <div class="edit-card">
        <h2>Edit Profil</h2>

        <form action="{{ route('profil.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- Foto Profil --}}
            <div class="form-group" style="text-align:center;">
                <img id="preview" 
                     src="{{ $profil && $profil->foto ? asset('storage/'.$profil->foto) : 'https://via.placeholder.com/150' }}" 
                     alt="Foto Profil" 
                     class="profile-photo-preview">
                <input type="file" name="foto" id="foto" accept="image/*" onchange="previewImage(event)">
            </div>

            {{-- Nama --}}
            <div class="form-group">
                <label for="nama_lengkap">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" value="{{ $profil->nama_lengkap ?? '' }}" required>
            </div>

            {{-- Email --}}
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" value="{{ $profil->email ?? '' }}" required>
            </div>

            {{-- Telepon --}}
         <div class="mb-3">
    <label for="no_hp" class="form-label">Nomor HP</label>
    <input type="text" name="no_hp" id="no_hp"
           class="form-control" value="{{ old('no_hp', $profil->no_hp) }}">
</div>

            {{-- Alamat --}}
            <div class="form-group">
                <label for="alamat">Alamat</label>
                <textarea name="alamat" rows="3">{{ $profil->alamat ?? '' }}</textarea>
            </div>

            {{-- Pekerjaan --}}
            <div class="form-group">
                <label for="pekerjaan">Pekerjaan</label>
                <input type="text" name="pekerjaan" value="{{ $profil->pekerjaan ?? '' }}">
            </div>

            {{-- Tombol --}}
            <button type="submit" class="btn-glow">💾 Simpan Perubahan</button>
            <a href="{{ route('profil.index') }}" class="back-link">← Kembali ke Profil</a>
        </form>
    </div>
</div>

<script>
    function previewImage(event) {
        const reader = new FileReader();
        reader.onload = function() {
            document.getElementById('preview').src = reader.result;
        }
        reader.readAsDataURL(event.target.files[0]);
    }
</script>
@endsection
