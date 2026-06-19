@extends('layouts.admin')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start mb-4 gap-3">
  <div>
    <h4 class="mb-1">Setup Admin</h4>
    <p class="text-muted mb-0">Halaman ini digunakan untuk membersihkan data seeded dan mempersiapkan ulang sistem setelah pengujian atau data sampel.</p>
  </div>
  <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm"><i data-lucide="arrow-left" width="16" height="16"></i>Kembali ke Dashboard</a>
</div>

<div class="row g-3">
  <div class="col-12 col-lg-8">
    <div class="card shadow-sm soft-danger-card">
      <div class="card-body">
        <div class="admin-icon mb-3"><i data-lucide="database-zap" width="22" height="22"></i></div>
        <h5 class="card-title">Hapus Semua Data Seed</h5>
        <p class="card-text text-muted">Gunakan tombol ini hanya ketika ingin menghapus seluruh data seeded dan memulai ulang input dari awal. Aksi ini akan mengosongkan tabel siswa, prodi, mapel, nilai, kuesioner, preferensi, dan hasil rekomendasi.</p>
        <form method="POST" action="{{ route('admin.setup.clear') }}" data-confirm="Apakah Anda yakin ingin menghapus semua data seeded?" class="d-inline-block">
          @csrf
          <button type="submit" class="btn btn-danger"><i data-lucide="trash-2" width="18" height="18"></i>Hapus Data Seed</button>
        </form>
      </div>
    </div>
  </div>
  <div class="col-12 col-lg-4">
    <div class="card shadow-sm h-100">
      <div class="card-body">
        <div class="admin-icon mb-3"><i data-lucide="shield-alert" width="22" height="22"></i></div>
        <h6 class="card-title">Peringatan</h6>
        <p class="text-muted mb-0">Data yang dihapus tidak dapat dikembalikan. Pastikan Anda telah mencadangkan data penting sebelum melakukan aksi ini.</p>
      </div>
    </div>
  </div>
</div>
@endsection
