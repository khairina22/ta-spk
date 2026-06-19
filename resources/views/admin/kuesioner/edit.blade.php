@extends('layouts.admin')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-3 mb-4">
  <div>
    <h4 class="mb-1">Edit Pertanyaan Kuesioner</h4>
    <p class="text-muted mb-0">Perbarui pertanyaan dan prodi terkait.</p>
  </div>
  <a href="{{ route('admin.kuesioner.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
</div>
<div class="card shadow-sm">
  <div class="card-body">
    <form method="POST" action="{{ route('admin.kuesioner.update', $kuesioner) }}" class="needs-validation" novalidate>
      @csrf @method('PUT')
      <div class="mb-4">
        <label class="form-label">Prodi</label>
        <select name="prodi_id" class="form-select" required>
          @foreach($prodis as $pr)
            <option value="{{ $pr->id }}" {{ $pr->id == $kuesioner->prodi_id ? 'selected' : '' }}>{{ $pr->nama_prodi }}</option>
          @endforeach
        </select>
        <div class="invalid-feedback">Pilih satu prodi.</div>
      </div>
      <div class="mb-4">
        <label class="form-label">Pertanyaan</label>
        <textarea name="pertanyaan" class="form-control" rows="4" required>{{ $kuesioner->pertanyaan }}</textarea>
        <div class="invalid-feedback">Pertanyaan wajib diisi.</div>
      </div>
      <div class="d-flex gap-2">
        <button class="btn btn-primary">Perbarui</button>
        <a href="{{ route('admin.kuesioner.index') }}" class="btn btn-outline-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection
