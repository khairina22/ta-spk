<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Arah.in Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
  <style>
    :root {
      --arah-primary: #4F46E5;
      --arah-secondary: #6366F1;
      --arah-accent: #8B5CF6;
      --arah-bg: #F8FAFC;
      --arah-card: #FFFFFF;
      --arah-text: #0F172A;
      --arah-muted: #64748B;
      --arah-border: #E2E8F0;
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
      color: var(--arah-text);
      font-family: 'Poppins', sans-serif;
    }

    .app-container {
      max-width: 1240px;
      margin: 0 auto;
      padding: 1.75rem 0 3rem;
    }

    .navbar {
      background: rgba(255, 255, 255, 0.90);
      box-shadow: 0 12px 35px rgba(15, 23, 42, 0.06);
      backdrop-filter: blur(16px);
    }

    .navbar-brand {
      color: var(--arah-text);
      display: inline-flex;
      align-items: center;
      gap: 0.65rem;
      font-weight: 800;
      letter-spacing: -0.02em;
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

    .navbar-nav .nav-link {
      color: var(--arah-muted);
      border-radius: 999px;
      margin-right: 0.25rem;
      padding: 0.65rem 0.9rem;
      display: inline-flex;
      align-items: center;
      gap: 0.45rem;
      font-size: 0.92rem;
      font-weight: 600;
    }

    .navbar-nav .nav-link.active,
    .navbar-nav .nav-link:hover {
      color: var(--arah-primary);
      background: rgba(79, 70, 229, 0.09);
    }

    .navbar-nav .nav-link.active {
      box-shadow: inset 0 0 0 1px rgba(79, 70, 229, 0.10);
    }

    .card {
      border: 1px solid rgba(226, 232, 240, 0.80);
      border-radius: var(--arah-radius);
      background: var(--arah-card);
      box-shadow: var(--arah-shadow);
    }

    .card-shadow {
      box-shadow: var(--arah-shadow);
    }

    .card-body {
      padding: 1.5rem;
    }

    .section-header {
      margin-bottom: 1.5rem;
    }

    .section-header h3,
    .section-header h4,
    h3,
    h4,
    h5,
    .card-title {
      color: var(--arah-text);
      font-weight: 700;
      letter-spacing: -0.02em;
    }

    .section-header p,
    .text-muted {
      color: var(--arah-muted) !important;
    }

    .btn {
      border-radius: 999px;
      font-weight: 600;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 0.45rem;
    }

    .btn-sm {
      border-radius: 999px;
      padding: 0.45rem 0.8rem;
      font-size: 0.82rem;
    }

    .btn-primary {
      border: 0;
      background: var(--arah-gradient);
      box-shadow: 0 14px 32px rgba(79, 70, 229, 0.22);
    }

    .btn-primary:hover,
    .btn-primary:focus {
      background: linear-gradient(135deg, #4338CA, #7C3AED);
      box-shadow: 0 18px 40px rgba(79, 70, 229, 0.30);
    }

    .btn-secondary {
      border: 0;
      color: var(--arah-primary);
      background: #EEF2FF;
    }

    .btn-secondary:hover,
    .btn-outline-secondary:hover {
      color: var(--arah-primary);
      background: #E0E7FF;
      border-color: #C7D2FE;
    }

    .btn-outline-secondary {
      color: var(--arah-muted);
      border-color: #CBD5E1;
    }

    .btn-danger {
      border: 0;
      background: #EF4444;
      box-shadow: 0 12px 28px rgba(239, 68, 68, 0.16);
    }

    .btn-outline-danger {
      color: #DC2626;
      border-color: #FCA5A5;
      background: #fff;
    }

    .btn-outline-danger:hover {
      color: #fff;
      background: #DC2626;
      border-color: #DC2626;
    }

    .btn-outline-warning {
      color: #B45309;
      border-color: #FCD34D;
      background: #FFFBEB;
    }

    .btn-outline-warning:hover {
      color: #78350F;
      background: #FEF3C7;
      border-color: #F59E0B;
    }

    .table-responsive {
      border-radius: var(--arah-radius);
    }

    .table {
      --bs-table-bg: #ffffff;
      --bs-table-striped-bg: #F8FAFC;
      --bs-table-hover-bg: #EEF2FF;
      border-color: var(--arah-border);
      color: var(--arah-text);
      margin-bottom: 0;
    }

    .table th,
    .table td {
      vertical-align: middle;
      padding: 1rem 0.95rem;
      border-color: var(--arah-border);
    }

    .table thead th {
      background: #F8FAFC;
      color: #334155;
      border-bottom: 1px solid var(--arah-border);
      font-size: 0.78rem;
      font-weight: 700;
      letter-spacing: 0.04em;
      text-transform: uppercase;
      white-space: nowrap;
    }

    .table-sm th,
    .table-sm td {
      padding: 0.85rem 0.8rem;
    }

    .table-actions {
      display: flex;
      flex-wrap: wrap;
      gap: 0.45rem;
      align-items: center;
    }

    .form-label {
      color: #334155;
      font-weight: 600;
    }

    .form-control,
    .form-select {
      border-radius: 0.9rem;
      padding: 0.9rem 1rem;
      border-color: #CBD5E1;
      color: var(--arah-text);
    }

    .form-control:focus,
    .form-select:focus {
      border-color: var(--arah-primary);
      box-shadow: 0 0 0 0.22rem rgba(79, 70, 229, 0.14);
    }

    .form-control.is-invalid,
    .form-select.is-invalid {
      border-color: #DC3545;
      box-shadow: none;
    }

    .form-check-input:checked {
      border-color: var(--arah-primary);
      background-color: var(--arah-primary);
    }

    .validation-note {
      font-size: 0.85rem;
      color: #DC3545;
    }

    .alert {
      border: 0;
      border-radius: 1rem;
      box-shadow: 0 12px 30px rgba(15, 23, 42, 0.06);
    }

    .badge.bg-primary,
    .badge.bg-info,
    .badge.bg-success,
    .badge.bg-warning {
      color: var(--arah-primary) !important;
      background: #EEF2FF !important;
    }

    .admin-icon {
      width: 2.9rem;
      height: 2.9rem;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      border-radius: 1rem;
      color: var(--arah-primary);
      background: #EEF2FF;
      flex: 0 0 auto;
    }

    .admin-profile-toggle {
      min-width: 0;
      border: 1px solid rgba(203, 213, 225, 0.85);
      color: var(--arah-text);
      background: #ffffff;
      box-shadow: 0 12px 26px rgba(15, 23, 42, 0.06);
    }

    .admin-profile-toggle:hover,
    .admin-profile-toggle:focus {
      color: var(--arah-primary);
      background: #EEF2FF;
      border-color: #C7D2FE;
    }

    .admin-avatar {
      width: 2rem;
      height: 2rem;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      border-radius: 999px;
      color: #ffffff;
      background: var(--arah-gradient);
      font-size: 0.82rem;
      font-weight: 700;
      flex: 0 0 auto;
    }

    .admin-profile-meta {
      min-width: 0;
      text-align: left;
      line-height: 1.15;
    }

    .admin-profile-meta strong,
    .admin-profile-meta span {
      display: block;
      max-width: 10.5rem;
      overflow: hidden;
      text-overflow: ellipsis;
      white-space: nowrap;
    }

    .admin-profile-meta span {
      color: var(--arah-muted);
      font-size: 0.73rem;
      font-weight: 500;
    }

    .dropdown-menu {
      border: 1px solid rgba(226, 232, 240, 0.92);
      border-radius: 1.1rem;
      box-shadow: var(--arah-shadow);
      padding: 0.55rem;
    }

    .dropdown-item {
      border-radius: 0.8rem;
      color: var(--arah-muted);
      font-size: 0.9rem;
      font-weight: 600;
      padding: 0.65rem 0.8rem;
    }

    .dropdown-item:hover,
    .dropdown-item:focus,
    .dropdown-item.active {
      color: var(--arah-primary);
      background: rgba(79, 70, 229, 0.09);
    }

    .dropdown-header {
      padding: 0.75rem 0.8rem 0.55rem;
    }

    .soft-danger-card {
      border-color: #FECACA;
      background: linear-gradient(180deg, #ffffff 0%, #FFF7F7 100%);
    }

    .pagination {
      gap: 0.35rem;
    }

    .page-link {
      border: 0;
      border-radius: 999px !important;
      color: var(--arah-muted);
      box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
    }

    .active > .page-link,
    .page-link.active {
      color: #ffffff;
      background: var(--arah-gradient);
    }

    .swal2-popup {
      border-radius: var(--arah-radius);
      font-family: 'Poppins', sans-serif;
    }

    .swal2-title {
      color: var(--arah-text);
      font-size: 1.15rem;
      font-weight: 700;
    }

    .swal2-html-container {
      color: var(--arah-muted);
      font-size: 0.95rem;
    }

    @media (max-width: 991.98px) {
      .navbar-nav {
        padding-top: 1rem;
      }

      .navbar-nav .nav-link {
        width: 100%;
        margin-right: 0;
      }

      .logout-wrap {
        padding-top: 0.75rem;
      }

      .admin-profile-toggle,
      .admin-profile-meta strong,
      .admin-profile-meta span {
        width: 100%;
        max-width: 100%;
      }
    }

    @media (max-width: 767.98px) {
      .app-container {
        padding-top: 1.25rem;
      }

      .card-body {
        padding: 1.2rem;
      }
    }
  </style>
  @stack('styles')
</head>
<body>
<nav class="navbar navbar-expand-xl navbar-light sticky-top">
  <div class="container">
    <a class="navbar-brand" href="{{ route('admin.dashboard') }}">
      <span class="brand-mark"><i data-lucide="sparkles" width="18" height="18"></i></span>
      Arah.in Admin
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsAdmin" aria-controls="navbarsAdmin" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarsAdmin">
      <ul class="navbar-nav me-auto mb-2 mb-xl-0">
        <li class="nav-item"><a class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><i data-lucide="layout-dashboard" width="17" height="17"></i>Dashboard</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->is('admin/prodi*') ? 'active' : '' }}" href="{{ route('admin.prodi.index') }}"><i data-lucide="graduation-cap" width="17" height="17"></i>Prodi</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->is('admin/mapel*') ? 'active' : '' }}" href="{{ route('admin.mapel.index') }}"><i data-lucide="book-open" width="17" height="17"></i>Mapel</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->is('admin/kuesioner*') ? 'active' : '' }}" href="{{ route('admin.kuesioner.index') }}"><i data-lucide="list-checks" width="17" height="17"></i>Kuesioner</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->is('admin/preferensi*') ? 'active' : '' }}" href="{{ route('admin.preferensi.index') }}"><i data-lucide="scale" width="17" height="17"></i>Preferensi</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->is('admin/setup*') ? 'active' : '' }}" href="{{ route('admin.setup.index') }}"><i data-lucide="settings" width="17" height="17"></i>Setup</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->is('admin/hasil*') ? 'active' : '' }}" href="{{ route('admin.hasil.index') }}"><i data-lucide="trophy" width="17" height="17"></i>Hasil</a></li>
      </ul>
      <div class="d-flex align-items-center logout-wrap">
        @php($adminUser = auth()->user())
        <div class="dropdown">
          <button class="btn btn-sm admin-profile-toggle dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
            <span class="admin-avatar">{{ strtoupper(substr($adminUser->name ?? 'A', 0, 1)) }}</span>
            <span class="admin-profile-meta d-none d-sm-block">
              <strong>{{ $adminUser->name }}</strong>
              <span>{{ $adminUser->email }}</span>
            </span>
          </button>
          <ul class="dropdown-menu dropdown-menu-end">
            <li class="dropdown-header">
              <div class="fw-bold text-dark">{{ $adminUser->name }}</div>
              <div class="small text-muted">{{ $adminUser->email }}</div>
            </li>
            <li><hr class="dropdown-divider"></li>
            <li>
              <a class="dropdown-item {{ request()->routeIs('admin.profile.show') ? 'active' : '' }}" href="{{ route('admin.profile.show') }}">
                <i data-lucide="user-circle" width="16" height="16"></i> Profil Saya
              </a>
            </li>
            <li>
              <a class="dropdown-item {{ request()->routeIs('admin.profile.password.edit') ? 'active' : '' }}" href="{{ route('admin.profile.password.edit') }}">
                <i data-lucide="key-round" width="16" height="16"></i> Ganti Password
              </a>
            </li>
            <li><hr class="dropdown-divider"></li>
            <li>
              <form method="POST" action="{{ route('admin.logout') }}" class="m-0" data-confirm="Anda yakin ingin keluar dari halaman admin?" data-confirm-title="Konfirmasi logout" data-confirm-button="Ya, logout">
                @csrf
                <button class="dropdown-item text-danger" type="submit"><i data-lucide="log-out" width="16" height="16"></i> Logout</button>
              </form>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</nav>

<div class="app-container container">
  @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
<script src="https://unpkg.com/lucide@latest"></script>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    if (window.lucide) {
      window.lucide.createIcons();
    }

    document.querySelectorAll('table').forEach(function (table) {
      table.classList.add('table-hover', 'align-middle');
    });

    const toast = Swal.mixin({
      toast: true,
      position: 'top-end',
      showConfirmButton: false,
      timer: 3200,
      timerProgressBar: true,
      background: '#ffffff',
      color: '#0F172A',
      customClass: { popup: 'shadow' }
    });

    @if(session('success'))
      toast.fire({ icon: 'success', title: @json(session('success')) });
    @endif
    @if(session('error'))
      toast.fire({ icon: 'error', title: @json(session('error')) });
    @endif
    @if(session('warning'))
      toast.fire({ icon: 'warning', title: @json(session('warning')) });
    @endif

    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
      form.addEventListener('submit', function (event) {
        event.preventDefault();
        Swal.fire({
          title: form.getAttribute('data-confirm-title') || 'Konfirmasi tindakan',
          text: form.getAttribute('data-confirm') || 'Data yang dihapus tidak dapat dikembalikan.',
          icon: 'warning',
          showCancelButton: true,
          confirmButtonText: form.getAttribute('data-confirm-button') || 'Ya, lanjutkan',
          cancelButtonText: 'Batal',
          reverseButtons: true,
          customClass: { confirmButton: 'btn btn-danger ms-2', cancelButton: 'btn btn-outline-secondary' },
          buttonsStyling: false
        }).then(function (result) {
          if (result.isConfirmed) {
            form.submit();
          }
        });
      });
    });

    var forms = document.querySelectorAll('.needs-validation');
    Array.prototype.slice.call(forms).forEach(function (form) {
      form.addEventListener('submit', function (event) {
        if (!form.checkValidity()) {
          event.preventDefault();
          event.stopPropagation();
          form.classList.add('was-validated');
          var invalid = form.querySelector('.is-invalid, :invalid');
          if (invalid) invalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
      }, false);
    });

    @if($errors->any())
      Swal.fire({
        icon: 'error',
        title: 'Validasi belum sesuai',
        html: `{!! '<ul class="text-start mb-0">'.collect($errors->all())->map(fn ($error) => '<li>'.e($error).'</li>')->implode('').'</ul>' !!}`,
        confirmButtonText: 'Periksa lagi',
        customClass: { confirmButton: 'btn btn-primary' },
        buttonsStyling: false
      });
    @endif
  });
</script>
@stack('scripts')
</body>
</html>
