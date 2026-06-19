@extends('layouts.admin')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-3 mb-4">
  <div>
    <h4 class="mb-1">Edit Mapel</h4>
    <p class="text-muted mb-0">Perbarui nama mata pelajaran.</p>
  </div>
  <a href="{{ route('admin.mapel.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
</div>
<div class="card shadow-sm">
  <div class="card-body">
    <form method="POST" action="{{ route('admin.mapel.update', $mapel) }}" class="needs-validation" novalidate>
      @csrf @method('PUT')
      <div class="mb-4">
        <label class="form-label">Nama Mapel</label>
        <input name="nama_mapel" class="form-control" value="{{ $mapel->nama_mapel }}" required>
        <div class="invalid-feedback">Nama mata pelajaran wajib diisi.</div>
      </div>
      <div class="d-flex gap-2">
        <button class="btn btn-primary">Perbarui</button>
        <a href="{{ route('admin.mapel.index') }}" class="btn btn-outline-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection
