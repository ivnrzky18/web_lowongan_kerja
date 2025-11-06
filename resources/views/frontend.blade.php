<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>CareerEase - Konsultasi Karier & Bursa Kerja</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

  <style>
    :root{
      --primary: #2563EB; /* utama */
      --secondary: #06B6D4;
      --accent: #F59E0B;
      --bg: #f7fafc;
      --dark: #0f172a;
      --white: #ffffff;
    }

    *{box-sizing:border-box}
    body{
      margin:0;
      font-family:'Poppins', sans-serif;
      background:var(--bg);
      color:var(--dark);
      -webkit-font-smoothing:antialiased;
      -moz-osx-font-smoothing:grayscale;
    }

    /* NAVBAR */
    .site-navbar {
      background: transparent;
      position: relative;
      z-index: 40;
      padding-top: 18px;
      padding-bottom: 10px;
    }
    .nav-container {
      background: rgba(255,255,255,0.85);
      backdrop-filter: blur(6px);
      border-radius: 12px;
      padding: 10px 18px;
      box-shadow: 0 6px 18px rgba(16,24,40,0.06);
    }
    .brand-title {
      font-weight:700;
      font-size:1.25rem;
      background: linear-gradient(90deg,var(--primary),var(--secondary));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    .nav-link { color: var(--dark) !important; font-weight:500; }
    .nav-link:hover { color: var(--secondary) !important; }

    /* Hero with curved blue shape like image */
    .hero-wrap {
      position: relative;
      overflow: visible;
      padding-bottom: 4rem;
    }
    .hero-top {
      background: linear-gradient(180deg, var(--primary), #1E40AF 80%);
      color: var(--white);
      border-bottom-left-radius: 60% 18%;
      border-bottom-right-radius: 60% 18%;
      padding: 4.5rem 0 6.5rem 0;
      text-align: center;
      box-shadow: inset 0 -30px 60px rgba(0,0,0,0.08);
    }
    .hero-top h1 {
      font-size: clamp(1.8rem, 3.6vw, 3rem);
      font-weight: 800;
      margin-bottom: 0.5rem;
      letter-spacing: -0.6px;
    }
    .hero-top p {
      max-width: 900px;
      margin: 0.35rem auto 1.2rem auto;
      opacity: 0.95;
      font-size: 1.05rem;
    }

    /* central card overlapping hero */
    .hero-card {
      max-width: 920px;
      margin: -90px auto 0 auto; /* pull up into the curve */
      background: linear-gradient(180deg, #ffffff, #fbfdff);
      border-radius: 16px;
      box-shadow: 0 18px 50px rgba(2,6,23,0.12);
      padding: 28px;
      display: flex;
      gap: 20px;
      align-items: center;
      justify-content: space-between;
      position: relative;
      z-index: 50;
    }

    .hero-left {
      display:flex;
      gap:18px;
      align-items:center;
    }

    .ceo-avatar {
      width: 140px;
      height: 140px;
      border-radius: 16px;
      object-fit: cover;
      box-shadow: 0 12px 36px rgba(2,6,23,0.12);
      border: 6px solid rgba(255,255,255,0.9);
      background: linear-gradient(135deg, #e6eefb, #f0fafe);
      transition: transform .25s ease;
    }
    .ceo-avatar:hover { transform: translateY(-6px) scale(1.02); }

    .ceo-info {
      min-width: 0;
    }
    .ceo-name { font-size: 1.35rem; font-weight:800; margin-bottom: 6px; color:var(--dark); }
    .ceo-role { color: var(--secondary); font-weight:700; margin-bottom:8px; }
    .ceo-desc { color:#475569; margin-bottom:8px; font-size:0.96rem; line-height:1.45; }

    .hero-actions { text-align:right; }
    .hero-actions .btn { margin-left:8px; min-width:140px; border-radius:10px; }

    @media (max-width: 991px) {
      .hero-card { flex-direction: column; text-align:center; padding:22px; }
      .hero-actions { text-align:center; width:100%; }
      .hero-left { flex-direction: column; gap:12px; align-items:center; }
    }

    /* FEATURES */
    .features { padding: 48px 0 24px 0; }
    .feature-card { border-radius:12px; padding:20px; box-shadow: 0 10px 30px rgba(2,6,23,0.06); background:#fff; height:100%; transition: transform .28s ease; }
    .feature-card:hover { transform: translateY(-8px); }

    /* Testimonials */
    .testimonials { padding: 30px 0 70px 0; }
    .testimonial { background:#fff; padding:22px; border-radius:12px; box-shadow:0 10px 30px rgba(2,6,23,0.06); }
    .testimonial p { font-style: italic; color:#334155; }
    .testimonial .who { margin-top:10px; font-weight:700; color: var(--primary); }

    /* Footer */
    footer.site-footer {
      background: linear-gradient(90deg,var(--primary),var(--secondary));
      color: #fff;
      padding: 28px 0;
      margin-top: 30px;
      border-top-left-radius: 10px;
      border-top-right-radius: 10px;
    }

    /* small helpers */
    .muted { color:#64748b; }
    .btn-outline-light-custom {
      color: var(--primary);
      background: transparent;
      border: 1px solid rgba(37,99,235,0.12);
    }

    /* Modal input focus */
    .form-control:focus { box-shadow: 0 0 0 0.12rem rgba(37,99,235,0.25); border-color: var(--primary); }
  </style>
</head>
<body>

  <!-- NAVBAR -->
  <nav class="site-navbar navbar navbar-expand-lg">
    <div class="container nav-container">
      <a class="navbar-brand brand-title" href="{{ url('/') }}">CareerEase</a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="mainNav">
        <ul class="navbar-nav ms-auto align-items-lg-center">
          <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Beranda</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ url('/mentor') }}">Mentor</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ url('/konsultasi') }}">Konsultasi</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ url('/lowongan') }}">Lowongan</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ url('/artikel') }}">Artikel</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ url('/tentang') }}">Tentang</a></li>

          @guest
            <li class="nav-item ms-3">
              <a class="btn btn-outline-light-custom btn-sm" href="#" data-bs-toggle="modal" data-bs-target="#loginModal">Login</a>
            </li>
            <li class="nav-item ms-2">
              <a class="btn btn-light btn-sm" href="#" data-bs-toggle="modal" data-bs-target="#registerModal">Register</a>
            </li>
          @else
            <li class="nav-item dropdown ms-3">
              <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">{{ Auth::user()->name }}</a>
              <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="{{ url('/dashboard') }}">Dashboard</a></li>
                <li>
                  <a class="dropdown-item" href="{{ route('logout') }}"
                     onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
                  <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">@csrf</form>
                </li>
              </ul>
            </li>
          @endguest
        </ul>
      </div>
    </div>
  </nav>

  <!-- HERO / TOP -->
  <section class="hero-wrap">
    <div class="hero-top">
      <div class="container">
        <h1>CareerEase</h1>
        <p>Temukan mentor, konsultasi karier, dan lowongan yang tepat — bangun karier impianmu bersama CareerEase.</p>
      </div>
    </div>

    <!-- central card overlapping the curve -->
    <div class="container">
      <div class="hero-card">
        <div class="hero-left">
          <!-- Image file should be at public/img/ivan.jpg -->
          <img src="{{ asset('img/ivan.jpg') }}" alt="Boss Ivan" class="ceo-avatar" onerror="this.onerror=null;this.src='https://via.placeholder.com/420x420.png?text=Boss+Ivan'">
          <div class="ceo-info">
            <div class="ceo-name">Don Ivan</div>
            <div class="ceo-role">Big Boss — CareerEase</div>
            <div class="ceo-desc">Pemimpin produk dan visi CareerEase. Fokus membangun pengalaman konsultasi karier yang praktis, personal, dan berdampak bagi pencari kerja & talent muda.</div>
            <div class="mt-2 d-none d-md-block">
            </div>
          </div>
        </div>

        <div class="hero-actions">
          <a href="{{ url('/konsultasi') }}" class="btn btn-outline-light btn-lg">Mulai Konsultasi</a>
          <a href="{{ url('/lowongan') }}" class="btn btn-light btn-lg text-primary">Lihat Lowongan</a>
        </div>
      </div>
    </div>
  </section>

  <main class="container">

    <!-- FEATURES -->
    <section class="features mt-5">
      <div class="row g-4">
        <div class="col-md-4">
          <div class="feature-card text-center p-4">
            <i class="fa-solid fa-comments fa-2x mb-3" style="color:var(--secondary)"></i>
            <h5 class="fw-bold">Konsultasi Karier</h5>
            <p class="text-muted mb-0">Bimbingan 1-on-1 dengan mentor profesional untuk rencana karier nyata.</p>
          </div>
        </div>

        <div class="col-md-4">
          <div class="feature-card text-center p-4">
            <i class="fa-solid fa-briefcase fa-2x mb-3" style="color:var(--secondary)"></i>
            <h5 class="fw-bold">Lowongan Terbaru</h5>
            <p class="text-muted mb-0">Kumpulan lowongan dan magang yang terkurasi sesuai kemampuanmu.</p>
          </div>
        </div>

        <div class="col-md-4">
          <div class="feature-card text-center p-4">
            <i class="fa-solid fa-user-tie fa-2x mb-3" style="color:var(--secondary)"></i>
            <h5 class="fw-bold">Mentor Profesional</h5>
            <p class="text-muted mb-0">Belajar langsung dari praktisi industri yang berpengalaman.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- TESTIMONIALS -->
    <section class="testimonials mt-4 mb-5">
      <div class="text-center mb-4">
        <h4 class="fw-bold">Apa Kata Pengguna</h4>
        <p class="muted">Cerita sukses dari pengguna CareerEase</p>
      </div>

      <div class="row g-4">
        <div class="col-md-6">
          <div class="testimonial p-4">
            <p>"Saya jadi tahu arah karier saya setelah konsultasi di CareerEase. Mentor-nya ramah dan profesional!"</p>
            <div class="who">— Delon, Mahasiswa</div>
          </div>
        </div>

        <div class="col-md-6">
          <div class="testimonial p-4">
            <p>"CareerEase membantu saya dapat kerja pertama saya. Platformnya mudah dipakai dan informatif!"</p>
            <div class="who">— Ferdinal, Fresh Graduate</div>
          </div>
        </div>
      </div>
    </section>

  </main>

  <footer class="site-footer">
    <div class="container text-center">
      <div class="row align-items-center">
        <div class="col-md-6 text-md-start">
          <strong>CareerEase</strong>
          <div class="small">Membantu pencari kerja terhubung dengan mentor & peluang karier.</div>
        </div>
        <div class="col-md-6 text-md-end mt-3 mt-md-0">
          <small>&copy; {{ date('Y') }} CareerEase. Semua Hak Dilindungi.</small>
        </div>
      </div>
    </div>
  </footer>

  <!-- LOGIN MODAL (connected to Laravel route('login')) -->
  <div class="modal fade" id="loginModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <form method="POST" action="{{ route('login') }}">
          @csrf
          <div class="modal-header">
            <h5 class="modal-title">Login</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" required autofocus>
            </div>
            <div class="mb-3">
              <label class="form-label">Password</label>
              <input type="password" name="password" class="form-control" required>
            </div>
          </div>
          <div class="modal-footer p-3">
            <button type="submit" class="btn btn-primary w-100">Login</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- REGISTER MODAL (connected to Laravel route('register')) -->
  <div class="modal fade" id="registerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <form method="POST" action="{{ route('register') }}">
          @csrf
          <div class="modal-header">
            <h5 class="modal-title">Register</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label">Nama</label>
              <input type="text" name="name" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Password</label>
              <input type="password" name="password" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Konfirmasi Password</label>
              <input type="password" name="password_confirmation" class="form-control" required>
            </div>
          </div>
          <div class="modal-footer p-3">
            <button type="submit" class="btn btn-primary w-100">Register</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Logout form used by navbar -->
  <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">@csrf</form>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Enhance modals: focus first input on show
    document.querySelectorAll('.modal').forEach(m => {
      m.addEventListener('shown.bs.modal', () => {
        const input = m.querySelector('input');
        if (input) input.focus();
      });
    });
  </script>
</body>
</html>
