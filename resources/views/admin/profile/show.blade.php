@extends('layouts.admin')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-3 mb-4">
  <div>
    <h4 class="mb-1">Profil Admin</h4>
    <p class="text-muted mb-0">Informasi akun admin yang sedang digunakan.</p>
  </div>
  <div class="d-flex flex-wrap gap-2">
    <a href="{{ route('admin.profile.edit') }}" class="btn btn-primary btn-sm"><i data-lucide="pencil" width="16" height="16"></i>Edit Profil</a>
    <a href="{{ route('admin.profile.password.edit') }}" class="btn btn-outline-secondary btn-sm"><i data-lucide="key-round" width="16" height="16"></i>Ganti Password</a>
  </div>
</div>

<div class="row g-4">
  <div class="col-12 col-xl-4">
    <div class="card card-shadow h-100 border-0">
      <div class="card-body text-center">
        <div class="admin-icon mx-auto mb-3" style="width: 5rem; height: 5rem; border-radius: 1.6rem;">
          <i data-lucide="user-circle" width="34" height="34"></i>
        </div>
        <h5 class="mb-1">{{ $admin->name }}</h5>
        <p class="text-muted mb-0">{{ $admin->email }}</p>
      </div>
    </div>
  </div>

  <div class="col-12 col-xl-8">
    <div class="card card-shadow border-0">
      <div class="card-body">
        <h5 class="mb-4">Detail Akun</h5>
        <div class="row g-3">
          <div class="col-12 col-md-4">
            <span class="d-block text-uppercase text-muted small mb-1">Nama</span>
            <div class="fw-semibold">{{ $admin->name }}</div>
          </div>
          <div class="col-12 col-md-4">
            <span class="d-block text-uppercase text-muted small mb-1">Username</span>
            <div class="fw-semibold">{{ $admin->username }}</div>
          </div>
          <div class="col-12 col-md-4">
            <span class="d-block text-uppercase text-muted small mb-1">Email</span>
            <div class="fw-semibold text-break">{{ $admin->email }}</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
