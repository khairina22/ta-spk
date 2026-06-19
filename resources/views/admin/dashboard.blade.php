@extends('layouts.admin')

@section('content')
<div class="section-header">
  <div>
    <h3 class="mb-1">Dashboard Admin</h3>
    <p class="text-muted mb-0">Ringkasan kinerja sistem dan statistik prodi secara singkat.</p>
  </div>
</div>

<div class="row g-4 mb-4">
  <div class="col-12 col-sm-6 col-xl-3">
    <div class="card card-shadow h-100 border-0">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-3">
          <div>
            <span class="d-block text-uppercase text-muted fs-xs mb-1">Total Siswa</span>
            <h2 class="mb-0">{{ number_format($totalSiswa) }}</h2>
          </div>
          <div class="admin-icon"><i data-lucide="users" width="22" height="22"></i></div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-12 col-sm-6 col-xl-3">
    <div class="card card-shadow h-100 border-0">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-3">
          <div>
            <span class="d-block text-uppercase text-muted fs-xs mb-1">Total Hasil</span>
            <h2 class="mb-0">{{ number_format($totalHasil) }}</h2>
          </div>
          <div class="admin-icon"><i data-lucide="bar-chart-3" width="22" height="22"></i></div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-12 col-sm-6 col-xl-3">
    <div class="card card-shadow h-100 border-0">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-3">
          <div>
            <span class="d-block text-uppercase text-muted fs-xs mb-1">Jumlah Prodi</span>
            <h2 class="mb-0">{{ number_format($totalProdi) }}</h2>
          </div>
          <div class="admin-icon"><i data-lucide="graduation-cap" width="22" height="22"></i></div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-12 col-sm-6 col-xl-3">
    <div class="card card-shadow h-100 border-0">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-3">
          <div>
            <span class="d-block text-uppercase text-muted fs-xs mb-1">Jumlah Mapel</span>
            <h2 class="mb-0">{{ number_format($totalMapel) }}</h2>
          </div>
          <div class="admin-icon"><i data-lucide="book-open" width="22" height="22"></i></div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="card card-shadow mb-4 border-0">
  <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
    <div>
      <h5 class="mb-1">Tindakan Cepat</h5>
      <p class="text-muted mb-0">Akses cepat ke konfigurasi setup dan pembersihan data seed.</p>
    </div>
    <a href="{{ route('admin.setup.index') }}" class="btn btn-primary"><i data-lucide="settings" width="18" height="18"></i>Buka Halaman Setup</a>
  </div>
</div>

<div class="row g-4 mb-5">
  <div class="col-12 col-lg-6">
    <div class="card card-shadow h-100 border-0">
      <div class="card-body">
        <h5 class="mb-3">Prodi Paling Sering Direkomendasikan</h5>
        @if($mostRecommendedProdi && $topProdiData)
          <p class="fs-5 mb-1"><strong>{{ $mostRecommendedProdi->nama_prodi }}</strong></p>
          <p class="text-muted mb-0">Direkomendasikan sebanyak <strong>{{ $topProdiData->total }}</strong> kali.</p>
        @else
          <p class="text-muted mb-0">Data rekomendasi belum tersedia.</p>
        @endif
      </div>
    </div>
  </div>
  <div class="col-12 col-lg-6">
    <div class="card card-shadow h-100 border-0">
      <div class="card-body">
        <h5 class="mb-3">Prodi Teratas</h5>
        <div class="table-responsive">
          <table class="table table-sm table-hover mb-0">
            <thead class="table-light">
              <tr>
                <th>Prodi</th>
                <th class="text-end">Jumlah</th>
              </tr>
            </thead>
            <tbody>
              @forelse($recommendedCounts->take(5) as $count)
                <tr>
                  <td>{{ $count->prodi->nama_prodi ?? '-' }}</td>
                  <td class="text-end">{{ $count->total }}</td>
                </tr>
              @empty
                <tr><td colspan="2" class="text-center text-muted">Tidak ada data rekomendasi.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row g-4 mb-5">
  <div class="col-12">
    <div class="card card-shadow border-0">
      <div class="card-body">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3">
          <div>
            <h5 class="mb-1">Daftar Prodi dan Mapel Pendukung</h5>
            <p class="text-muted mb-0">Lihat prodi dan mata pelajaran yang terkait.</p>
          </div>
        </div>
        <div class="table-responsive">
          <table class="table table-bordered table-striped align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th>Prodi</th>
                <th>Mapel Pendukung</th>
              </tr>
            </thead>
            <tbody>
              @forelse($prodis as $prodi)
                <tr>
                  <td>{{ $prodi->nama_prodi }}</td>
                  <td>
                    @if($prodi->mapel->count())
                      {{ $prodi->mapel->pluck('nama_mapel')->join(', ') }}
                    @else
                      <span class="text-muted">Tidak ada mapel</span>
                    @endif
                  </td>
                </tr>
              @empty
                <tr><td colspan="2" class="text-center text-muted">Belum ada data prodi.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row g-4 mb-5">
  <div class="col-12 col-lg-6">
    <div class="card card-shadow h-100 border-0">
      <div class="card-body">
        <h5 class="mb-3">Skala Saaty AHP</h5>
        <div class="table-responsive">
          <table class="table table-bordered table-striped mb-0">
            <thead class="table-light">
              <tr>
                <th>Nilai</th>
                <th>Makna</th>
              </tr>
            </thead>
            <tbody>
              <tr><td>1</td><td>Kesetaraan / sama penting</td></tr>
              <tr><td>2</td><td>Marginal / sedikit lebih penting</td></tr>
              <tr><td>3</td><td>Sedikit lebih penting</td></tr>
              <tr><td>4</td><td>Antara 3 dan 5</td></tr>
              <tr><td>5</td><td>Lebih penting</td></tr>
              <tr><td>6</td><td>Antara 5 dan 7</td></tr>
              <tr><td>7</td><td>Secara kuat lebih penting</td></tr>
              <tr><td>8</td><td>Antara 7 dan 9</td></tr>
              <tr><td>9</td><td>Sangat mutlak lebih penting</td></tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
  <div class="col-12 col-lg-6">
    <div class="card card-shadow h-100 border-0">
      <div class="card-body">
        <h5 class="mb-3">Random Index (RI) Konsistensi</h5>
        <div class="table-responsive">
          <table class="table table-bordered table-striped mb-0">
            <thead class="table-light">
              <tr>
                <th>Orde Matriks</th>
                <th>Random Index (RI)</th>
              </tr>
            </thead>
            <tbody>
              <tr><td>1</td><td>0.00</td></tr>
              <tr><td>2</td><td>0.00</td></tr>
              <tr><td>3</td><td>0.58</td></tr>
              <tr><td>4</td><td>0.90</td></tr>
              <tr><td>5</td><td>1.12</td></tr>
              <tr><td>6</td><td>1.24</td></tr>
              <tr><td>7</td><td>1.32</td></tr>
              <tr><td>8</td><td>1.41</td></tr>
              <tr><td>9</td><td>1.45</td></tr>
              <tr><td>10</td><td>1.49</td></tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
