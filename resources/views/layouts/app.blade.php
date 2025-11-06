<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CareerEase</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            background: radial-gradient(circle at top, #0a0f1a 0%, #000000 100%);
            color: #e2e8f0;
            min-height: 100vh;
            font-family: 'Poppins', sans-serif;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }

        nav.navbar {
            background-color: rgba(15, 23, 42, 0.95);
            box-shadow: 0 4px 15px rgba(0,0,0,0.6);
            backdrop-filter: blur(8px);
        }
        .navbar-brand {
            color: #38bdf8 !important;
            font-weight: 700;
            font-size: 1.4rem;
            transition: 0.3s;
        }
        .navbar-brand:hover {
            color: #7dd3fc !important;
            transform: scale(1.05);
        }
        .navbar-nav .nav-link {
            color: #cbd5e1 !important;
            transition: 0.3s;
            font-weight: 500;
        }
        .navbar-nav .nav-link:hover {
            color: #38bdf8 !important;
            transform: translateY(-2px);
        }

        /* Bagian konten utama */
        .container-content {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            flex-direction: column;
            padding: 80px 20px;
            animation: fadeIn 1s ease-in-out;
        }
        .container-content h1 {
            font-size: 2.6rem;
            color: #38bdf8;
            font-weight: 700;
            margin-bottom: 15px;
            animation: slideUp 1s ease forwards;
        }
        .container-content p {
            color: #cbd5e1;
            max-width: 650px;
            font-size: 1.1rem;
            animation: slideUp 1.3s ease forwards;
        }

        @keyframes fadeIn {
            from {opacity: 0;}
            to {opacity: 1;}
        }
        @keyframes slideUp {
            from {opacity: 0; transform: translateY(30px);}
            to {opacity: 1; transform: translateY(0);}
        }

        .btn-custom {
            margin-top: 25px;
            background-color: #38bdf8;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            color: #0f172a;
            transition: 0.3s;
        }
        .btn-custom:hover {
            background-color: #7dd3fc;
            transform: scale(1.05);
        }

        footer {
            background-color: #0f172a;
            text-align: center;
            padding: 15px 0;
            margin-top: auto;
            color: #94a3b8;
            font-size: 14px;
        }

        .dropdown-menu {
            background-color: #1e293b;
            border: 1px solid #334155;
        }
        .dropdown-item {
            color: #e2e8f0;
            transition: 0.2s;
        }
        .dropdown-item:hover {
            background-color: #38bdf8;
            color: #0f172a;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark px-4 fixed-top">
        <a class="navbar-brand" href="{{ route('dashboard') }}">CareerEase</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a></li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="pendidikanDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Konsultasi
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="pendidikanDropdown">
                        <li><a class="dropdown-item" href="{{ route('pendidikan.index') }}">Pendidikan Umum</a></li>
                        <li><a class="dropdown-item" href="{{ route('karier.index') }}">Karier & Pekerjaan</a></li>
                        <li><a class="dropdown-item" href="#">Pengembangan Diri</a></li>
                        <li><a class="dropdown-item" href="#">Wirausaha</a></li>
                        <li><a class="dropdown-item" href="#">Profesional</a></li>
                    </ul>
                </li>

                      <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="mentorDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Mentor
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="mentorDropdown">
                        <li><a class="dropdown-item" href="{{ route('mentor.index') }}">Data Mentor</a></li>
                        <li><a class="dropdown-item" href="{{ route('jadwalmentor.index') }}">Jadwal Mentor</a></li>
                    </ul>
                </li>

                <li class="nav-item"><a class="nav-link" href="{{ route('artikel.index') }}">Artikel</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="pelatihanDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Pelatihan
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="pelatihanDropdown">
                        <li><a class="dropdown-item" href="{{ route('pelatihan.index') }}">Daftar Pelatihan</a></li>
                    </ul>
                </li>

               <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="lowonganDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Lowongan
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="lowonganDropdown">
                        <li><a class="dropdown-item" href="{{ route('lowongan.index') }}">Daftar Lowongan</a></li>
                        <li><a class="dropdown-item" href="{{ route('lamaran.index') }}">Lamaran</a></li>
                    </ul>
                </li>
                <li class="nav-item"><a class="nav-link" href="{{ route('profil.index') }}">Profil</a></li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        {{ Auth::user()->name ?? 'Akun' }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item">Logout</button>
                            
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>

    {{-- Jika halaman dashboard, tampilkan teks utama --}}
    @if (Request::routeIs('dashboard'))
    <div class="container-content">
        <h1>Selamat Datang di CareerEase</h1>
        <p>Temukan mentor, pelajari hal baru, dan wujudkan masa depan karier terbaikmu bersama CareerEase.</p>
    </div>
    @endif

    {{-- Konten halaman lain --}}
    <div class="container-content">
        @yield('content')
    </div>

    <footer>
        © {{ date('Y') }} CareerEase. Semua hak dilindungi.
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
