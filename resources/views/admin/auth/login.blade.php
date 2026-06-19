@extends('layouts.public')

@section('content')
<div class="row justify-content-center">
  <div class="col-12 col-sm-10 col-md-6 col-lg-4">
    <div class="card shadow-sm border-0">
      <div class="card-body">
        <div class="text-center mb-4">
          <div class="section-eyebrow mb-2">Arah.in Admin</div>
          <h4 class="fw-bold mb-1">Login Admin</h4>
          <p class="text-muted mb-0">Masuk untuk mengelola data prodi, mapel, preferensi, dan hasil rekomendasi.</p>
        </div>

        @if($errors->any())
          <div class="alert alert-danger">
            <ul class="mb-0">
              @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form method="POST" action="{{ route('admin.login.post') }}" class="needs-validation" novalidate>
          @csrf
          <div class="mb-3">
            <label class="form-label">Username</label>
            <input name="username" value="{{ old('username') }}" class="form-control" required>
            <div class="invalid-feedback">Username wajib diisi.</div>
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input name="password" type="password" class="form-control" required>
            <div class="invalid-feedback">Password wajib diisi.</div>
          </div>
          <button class="btn btn-primary w-100">Login</button>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
