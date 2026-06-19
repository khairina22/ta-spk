@extends('layouts.admin')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-3 mb-4">
  <div>
    <h4 class="mb-1">Edit Profil Admin</h4>
    <p class="text-muted mb-0">Perbarui nama, username, dan email admin.</p>
  </div>
  <a href="{{ route('admin.profile.show') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
</div>

<div class="card card-shadow border-0">
  <div class="card-body">
    <form method="POST" action="{{ route('admin.profile.update') }}" class="needs-validation" novalidate>
      @csrf
      @method('PUT')

      <div class="row g-4">
        <div class="col-12 col-lg-6">
          <label class="form-label" for="name">Nama</label>
          <input id="name" name="name" class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}" value="{{ old('name', $admin->name) }}" required>
          @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
          @else
            <div class="invalid-feedback">Nama wajib diisi.</div>
          @enderror
        </div>

        <div class="col-12 col-lg-6">
          <label class="form-label" for="username">Username</label>
          <input id="username" name="username" class="form-control {{ $errors->has('username') ? 'is-invalid' : '' }}" value="{{ old('username', $admin->username) }}" required>
          @error('username')
            <div class="invalid-feedback">{{ $message }}</div>
          @else
            <div class="invalid-feedback">Username wajib diisi.</div>
          @enderror
        </div>

        <div class="col-12">
          <label class="form-label" for="email">Email</label>
          <input id="email" type="email" name="email" class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}" value="{{ old('email', $admin->email) }}" required>
          @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
          @else
            <div class="invalid-feedback">Email wajib diisi dengan format yang valid.</div>
          @enderror
        </div>
      </div>

      <div class="d-flex flex-wrap gap-2 mt-4">
        <button class="btn btn-primary" type="submit"><i data-lucide="save" width="18" height="18"></i>Simpan Perubahan</button>
        <a href="{{ route('admin.profile.show') }}" class="btn btn-outline-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection
