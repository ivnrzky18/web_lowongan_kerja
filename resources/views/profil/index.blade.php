@extends('layouts.app')

@section('content')
<style>
    /* Background animasi */
    body {
        background: linear-gradient(-45deg, #0f172a, #1e293b, #0f172a, #000);
        background-size: 400% 400%;
        animation: gradientMove 10s ease infinite;
        color: white;
    }
    @keyframes gradientMove {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    .profile-wrapper {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem;
    }

    .profile-card {
        background: rgba(30, 41, 59, 0.8);
        backdrop-filter: blur(10px);
        border-radius: 25px;
        padding: 2.5rem;
        box-shadow: 0 0 30px rgba(0, 255, 255, 0.1);
        text-align: center;
        max-width: 450px;
        transition: all 0.4s ease;
        border: 1px solid rgba(59, 130, 246, 0.3);
    }

    .profile-card:hover {
        transform: scale(1.03);
        box-shadow: 0 0 40px rgba(59, 130, 246, 0.4);
    }

    .profile-photo {
        width: 170px;
        height: 170px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #3b82f6;
        box-shadow: 0 0 25px rgba(59,130,246,0.6);
        transition: all 0.3s;
    }

    .profile-photo:hover {
        transform: scale(1.05) rotate(2deg);
        box-shadow: 0 0 35px rgba(59,130,246,0.9);
    }

    .profile-name {
        font-size: 1.8rem;
        font-weight: 700;
        margin-top: 1rem;
        color: #ffffff;
        text-shadow: 0 0 10px rgba(59,130,246,0.6);
    }

    .profile-role {
        color: #60a5fa;
        font-size: 1rem;
        margin-bottom: 1.5rem;
    }

    .profile-info {
        text-align: left;
        margin: 1rem auto;
        color: #d1d5db;
    }

    .profile-info p {
        margin-bottom: 0.5rem;
        border-bottom: 1px solid rgba(255,255,255,0.1);
        padding-bottom: 0.3rem;
    }

    .btn-glow {
        display: inline-block;
        margin-top: 1.5rem;
        padding: 0.7rem 2rem;
        border-radius: 9999px;
        background: linear-gradient(90deg, #2563eb, #3b82f6);
        color: white;
        font-weight: 600;
        text-decoration: none;
        box-shadow: 0 0 20px rgba(59,130,246,0.5);
        transition: all 0.3s ease;
    }

    .btn-glow:hover {
        background: linear-gradient(90deg, #1d4ed8, #2563eb);
        box-shadow: 0 0 30px rgba(59,130,246,0.8);
        transform: scale(1.05);
    }
</style>

<div class="profile-wrapper">
    <div class="profile-card">
        @if($profil && $profil->foto)
            <img src="{{ asset('storage/' . $profil->foto) }}" alt="Foto Profil" class="profile-photo">
        @else
            <img src="{{ asset('images/default.png') }}" alt="Default Foto" class="profile-photo">
        @endif

        <h1 class="profile-name">{{ $profil->nama_lengkap ?? 'Nama Belum Diisi' }}</h1>
        <p class="profile-role">Member CareerEase</p>

        <div class="profile-info">
            <p><strong>Email:</strong> {{ $profil->email ?? '-' }}</p>
            <p><strong>Telepon:</strong> {{ $profil->no_hp ?? '-' }}</p>
            <p><strong>Alamat:</strong> {{ $profil->alamat ?? '-' }}</p>
            <p><strong>Pekerjaan:</strong> {{ $profil->pekerjaan ?? '-' }}</p>
        </div>

        <a href="{{ route('profil.edit') }}" class="btn-glow">✏️ Edit Profil</a>
    </div>
</div>
@endsection
