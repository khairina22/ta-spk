@extends('layouts.admin')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-3 mb-4">
  <div>
    <h4 class="mb-1">Tambah Mapel</h4>
    <p class="text-muted mb-0">Tambahkan mata pelajaran baru untuk prodi dan perhitungan rekomendasi.</p>
  </div>
  <a href="{{ route('admin.mapel.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
</div>
<div class="card shadow-sm">
  <div class="card-body">
    <form method="POST" action="{{ route('admin.mapel.store') }}" class="needs-validation" novalidate>
      @csrf
      <div class="mb-4">
        <label class="form-label">Nama Mapel</label>
        <input name="nama_mapel" class="form-control" required>
        <div class="invalid-feedback">Nama mata pelajaran wajib diisi.</div>
      </div>
      <div class="d-flex gap-2">
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.mapel.index') }}" class="btn btn-outline-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection
