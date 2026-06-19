<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Arah.in - Smart Recommendation for Your Future</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root {
      --arah-primary: #4F46E5;
      --arah-secondary: #6366F1;
      --arah-accent: #8B5CF6;
      --arah-bg: #F8FAFC;
      --arah-card: #FFFFFF;
      --arah-text: #0F172A;
      --arah-muted: #64748B;
      --arah-gradient: linear-gradient(135deg, #4F46E5, #8B5CF6);
      --arah-shadow: 0 24px 70px rgba(15, 23, 42, 0.10);
      --arah-radius: 20px;
    }

    body {
      min-height: 100vh;
      background:
        radial-gradient(circle at top left, rgba(79, 70, 229, 0.10), transparent 34rem),
        radial-gradient(circle at top right, rgba(139, 92, 246, 0.11), transparent 30rem),
        var(--arah-bg);
      font-family: 'Poppins', sans-serif;
      color: var(--arah-text);
    }

    .app-container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 1.25rem 0;
    }

    .navbar {
      background: rgba(255, 255, 255, 0.88);
      box-shadow: 0 12px 35px rgba(15, 23, 42, 0.06);
      backdrop-filter: blur(16px);
    }

    .navbar-brand {
      color: var(--arah-text);
      font-weight: 800;
      letter-spacing: -0.02em;
      display: inline-flex;
      align-items: center;
      gap: 0.65rem;
    }

    .brand-mark {
      width: 2.35rem;
      height: 2.35rem;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      border-radius: 0.9rem;
      color: #ffffff;
      background: var(--arah-gradient);
      box-shadow: 0 14px 30px rgba(79, 70, 229, 0.25);
    }

    .nav-link {
      color: var(--arah-muted);
      margin-right: 0.5rem;
      padding: 0.6rem 0.9rem;
      border-radius: 999px;
      font-weight: 500;
    }

    .nav-link.active,
    .nav-link:hover {
      color: var(--arah-primary);
      background: rgba(79, 70, 229, 0.09);
    }

    .hero-card,
    .stat-card,
    .content-card,
    .public-card {
      border-radius: var(--arah-radius);
      box-shadow: var(--arah-shadow);
      border: none;
      background: var(--arah-card);
    }

    .hero-card .card-body,
    .content-card .card-body,
    .stat-card .card-body,
    .public-card .card-body {
      padding: 2rem;
    }

    .btn {
      border-radius: 999px;
      font-weight: 600;
    }

    .btn-primary {
      padding: 0.95rem 1.8rem;
      border: 0;
      background: var(--arah-gradient);
      box-shadow: 0 16px 35px rgba(79, 70, 229, 0.25);
    }

    .btn-primary:hover,
    .btn-primary:focus {
      background: linear-gradient(135deg, #4338CA, #7C3AED);
      box-shadow: 0 18px 40px rgba(79, 70, 229, 0.32);
    }

    .btn-outline-secondary {
      border-color: #dbe4ef;
      color: var(--arah-muted);
    }

    .btn-outline-secondary:hover {
      background: #eef2ff;
      border-color: #c7d2fe;
      color: var(--arah-primary);
    }

    .text-muted {
      color: var(--arah-muted) !important;
    }

    .text-primary {
      color: var(--arah-primary) !important;
    }

    .badge.bg-info {
      color: var(--arah-primary) !important;
      background: #eef2ff !important;
    }

    .section-eyebrow {
      color: var(--arah-primary);
      font-size: 0.78rem;
      font-weight: 700;
      letter-spacing: 0.08em;
      text-transform: uppercase;
    }

    .soft-icon {
      width: 3rem;
      height: 3rem;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      border-radius: 1rem;
      color: var(--arah-primary);
      background: #eef2ff;
    }

    .footer-link {
      color: #cbd5e1;
      text-decoration: none;
      font-size: 0.82rem;
    }

    .footer-link:hover {
      color: #ffffff;
    }

    .site-footer {
      background: #0f172a;
      color: #e2e8f0;
      margin-top: 4rem;
    }

    .site-footer .app-container {
      padding-top: 2rem;
      padding-bottom: 2rem;
    }

    .chart-container {
      min-height: 320px;
    }

    @media (max-width: 767.98px) {
      .hero-card .card-body,
      .content-card .card-body,
      .stat-card .card-body,
      .public-card .card-body {
        padding: 1.35rem;
      }
    }
  </style>
  @stack('styles')
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light sticky-top">
  <div class="container app-container">
    <a class="navbar-brand" href="{{ route('home') }}">
      <span class="brand-mark"><i data-lucide="sparkles" width="18" height="18"></i></span>
      Arah.in
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#publicNavbar" aria-controls="publicNavbar" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="publicNavbar">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->is('daftar') ? 'active' : '' }}" href="{{ route('siswa.create') }}">Mulai Tes</a></li>
      </ul>
    </div>
  </div>
</nav>

<main class="container app-container">
  @yield('content')
</main>

<footer class="site-footer">
  <div class="container app-container">
    <div class="row align-items-center gy-3">
      <div class="col-lg-8">
        <h5 class="mb-2">Arah.in - Smart Recommendation for Your Future</h5>
        <p class="mb-0 text-white-50">Membantu calon mahasiswa menentukan pilihan program studi secara lebih tepat, cepat, dan terarah.</p>
      </div>
      <div class="col-lg-4 text-lg-end">
        <a href="{{ route('admin.login') }}" class="footer-link">Admin</a>
      </div>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="https://unpkg.com/lucide@latest"></script>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    if (window.lucide) {
      window.lucide.createIcons();
    }
  });
</script>
@stack('scripts')
</body>
</html>
