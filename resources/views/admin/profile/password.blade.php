@extends('layouts.admin')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-3 mb-4">
  <div>
    <h4 class="mb-1">Ganti Password</h4>
    <p class="text-muted mb-0">Gunakan password baru minimal 8 karakter.</p>
  </div>
  <a href="{{ route('admin.profile.show') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
</div>

<div class="card card-shadow border-0">
  <div class="card-body">
    <form method="POST" action="{{ route('admin.profile.password.update') }}" class="needs-validation" novalidate>
      @csrf
      @method('PUT')

      <div class="row g-4">
        <div class="col-12">
          <label class="form-label" for="current_password">Password Lama</label>
          <input id="current_password" type="password" name="current_password" class="form-control {{ $errors->has('current_password') ? 'is-invalid' : '' }}" required autocomplete="current-password">
          @error('current_password')
            <div class="invalid-feedback">{{ $message }}</div>
          @else
            <div class="invalid-feedback">Password lama wajib diisi.</div>
          @enderror
        </div>

        <div class="col-12 col-lg-6">
          <label class="form-label" for="password">Password Baru</label>
          <input id="password" type="password" name="password" class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}" required minlength="8" autocomplete="new-password">
          @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
          @else
            <div class="invalid-feedback">Password baru wajib diisi minimal 8 karakter.</div>
          @enderror
        </div>

        <div class="col-12 col-lg-6">
          <label class="form-label" for="password_confirmation">Konfirmasi Password Baru</label>
          <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required minlength="8" autocomplete="new-password">
          <div class="invalid-feedback">Konfirmasi password baru wajib diisi.</div>
        </div>
      </div>

      <div class="d-flex flex-wrap gap-2 mt-4">
        <button class="btn btn-primary" type="submit"><i data-lucide="key-round" width="18" height="18"></i>Ganti Password</button>
        <a href="{{ route('admin.profile.show') }}" class="btn btn-outline-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection
