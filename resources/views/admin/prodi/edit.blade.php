@extends('layouts.admin')

@push('styles')
<style>
  .mapel-picker {
    border: 1px solid #e2e8f0;
    border-radius: 20px;
    padding: 1rem;
    background: #ffffff;
  }

  .mapel-picker.is-invalid-mapel {
    border-color: #dc3545;
    box-shadow: 0 0 0 0.18rem rgba(220, 53, 69, 0.08);
  }
</style>
@endpush

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-3 mb-4">
  <div>
    <h4 class="mb-1">Edit Prodi</h4>
    <p class="text-muted mb-0">Perbarui nama prodi dan mata pelajaran pendukungnya.</p>
  </div>
  <a href="{{ route('admin.prodi.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
</div>
<div class="card shadow-sm">
  <div class="card-body">
    <form method="POST" action="{{ route('admin.prodi.update', $prodi) }}" class="needs-validation" novalidate>
      @csrf @method('PUT')
      <div class="mb-4">
        <label class="form-label">Nama Prodi</label>
        <input name="nama_prodi" class="form-control {{ $errors->has('nama_prodi') ? 'is-invalid' : '' }}" value="{{ old('nama_prodi', $prodi->nama_prodi) }}" required>
        @error('nama_prodi')
          <div class="invalid-feedback">{{ $message }}</div>
        @else
          <div class="invalid-feedback">Nama prodi wajib diisi.</div>
        @enderror
      </div>
      <div class="mb-4">
        <label class="form-label">Mapel Pendukung</label>
        @php
          $selectedMapels = old('mapel_id', $prodi->mapel->pluck('id')->toArray());
        @endphp
        <div class="mapel-picker {{ $errors->has('mapel_id') ? 'is-invalid-mapel' : '' }}">
        <div class="row g-2">
          @foreach(App\Models\Mapel::all() as $m)
            <div class="col-6 col-lg-4">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="mapel_id[]" value="{{ $m->id }}" id="mapel-{{ $m->id }}" {{ in_array($m->id, $selectedMapels) ? 'checked' : '' }}>
                <label class="form-check-label" for="mapel-{{ $m->id }}">{{ $m->nama_mapel }}</label>
              </div>
            </div>
          @endforeach
        </div>
        </div>
        @error('mapel_id')
          <div class="text-danger small mt-2">{{ $message }}</div>
        @else
          <div class="text-muted small mt-2">Pilih minimal satu mapel pendukung.</div>
        @enderror
      </div>
      <div class="d-flex gap-2">
        <button class="btn btn-primary">Perbarui</button>
        <a href="{{ route('admin.prodi.index') }}" class="btn btn-outline-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection
