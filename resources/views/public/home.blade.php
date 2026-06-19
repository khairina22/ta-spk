@extends('layouts.public')

@section('content')
<section class="row align-items-center gy-4 py-4 py-lg-5">
  <div class="col-lg-7">
    <div class="section-eyebrow mb-3">Smart Recommendation for Your Future</div>
    <h1 class="display-4 fw-bold mb-4" style="letter-spacing: -0.04em;">Temukan arah program studi yang paling tepat bersama Arah.in.</h1>
    <p class="lead text-muted mb-4">
      Arah.in membantu calon mahasiswa menemukan arah pilihan program studi dengan sistem rekomendasi berbasis data. Proses analisis dilakukan secara otomatis menggunakan metode pengambilan keputusan sehingga pengguna dapat memperoleh hasil rekomendasi yang lebih cepat, efisien, dan terpercaya.
    </p>
    <div class="d-flex flex-column flex-sm-row gap-3">
      <a href="{{ route('siswa.create') }}" class="btn btn-primary btn-lg d-inline-flex align-items-center justify-content-center gap-2">
        Mulai Tes Sekarang
        <i data-lucide="arrow-right" width="19" height="19"></i>
      </a>
      <a href="#cara-kerja" class="btn btn-outline-secondary btn-lg">Pelajari Sistem</a>
    </div>
  </div>
  <div class="col-lg-5">
    <div class="hero-visual public-card overflow-hidden">
      <div class="hero-gradient p-4 p-lg-5 text-white">
        <div class="d-flex justify-content-between align-items-start mb-5">
          <div>
            <p class="mb-1 text-white-50">Smart Recommendation for Your Future</p>
            <h2 class="fw-bold mb-0">Arah.in</h2>
          </div>
          <span class="soft-icon bg-white text-primary"><i data-lucide="brain-circuit" width="24" height="24"></i></span>
        </div>
        <div class="glass-card mb-3">
          <div class="d-flex align-items-center gap-3">
            <span class="mini-dot"></span>
            <div>
              <p class="mb-1 fw-semibold">Analisis Kriteria</p>
              <p class="mb-0 text-white-50 small">AHP menentukan bobot penilaian secara terstruktur.</p>
            </div>
          </div>
        </div>
        <div class="glass-card">
          <div class="d-flex align-items-center gap-3">
            <span class="mini-dot"></span>
            <div>
              <p class="mb-1 fw-semibold">Ranking Rekomendasi</p>
              <p class="mb-0 text-white-50 small">TOPSIS mengurutkan pilihan prodi yang paling sesuai.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="row gy-4 mt-2">
  <div class="col-md-4">
    <div class="public-card h-100">
      <div class="card-body">
        <span class="soft-icon mb-4"><i data-lucide="database" width="23" height="23"></i></span>
        <h5 class="fw-bold mb-2">Berbasis Data</h5>
        <p class="text-muted mb-0">Rekomendasi disusun dari data nilai, preferensi, dan pertanyaan kuesioner siswa.</p>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="public-card h-100">
      <div class="card-body">
        <span class="soft-icon mb-4"><i data-lucide="workflow" width="23" height="23"></i></span>
        <h5 class="fw-bold mb-2">Metode AHP & TOPSIS</h5>
        <p class="text-muted mb-0">AHP membantu pembobotan kriteria, TOPSIS menghasilkan ranking program studi.</p>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="public-card h-100">
      <div class="card-body">
        <span class="soft-icon mb-4"><i data-lucide="rocket" width="23" height="23"></i></span>
        <h5 class="fw-bold mb-2">Cepat dan Terarah</h5>
        <p class="text-muted mb-0">Siswa bisa mendapatkan gambaran rekomendasi dengan proses yang ringkas dan mudah dipahami.</p>
      </div>
    </div>
  </div>
</section>

<section class="row gy-4 mt-4">
  <div class="col-12 col-lg-4">
    <div class="public-card stat-card h-100">
      <div class="card-body d-flex align-items-center gap-3">
        <span class="soft-icon"><i data-lucide="users" width="23" height="23"></i></span>
        <div>
          <p class="text-muted small mb-1">Siswa Terdaftar</p>
          <h3 class="fw-bold mb-1">{{ number_format($summary['siswa']) }}</h3>
          <p class="text-muted small mb-0">Telah menggunakan sistem rekomendasi.</p>
        </div>
      </div>
    </div>
  </div>
  <div class="col-12 col-lg-4">
    <div class="public-card stat-card h-100">
      <div class="card-body d-flex align-items-center gap-3">
        <span class="soft-icon"><i data-lucide="graduation-cap" width="23" height="23"></i></span>
        <div>
          <p class="text-muted small mb-1">Pilihan Prodi</p>
          <h3 class="fw-bold mb-1">{{ number_format($summary['prodi']) }}</h3>
          <p class="text-muted small mb-0">Program studi siap direkomendasikan.</p>
        </div>
      </div>
    </div>
  </div>
  <div class="col-12 col-lg-4">
    <div class="public-card stat-card h-100">
      <div class="card-body d-flex align-items-center gap-3">
        <span class="soft-icon"><i data-lucide="list-checks" width="23" height="23"></i></span>
        <div>
          <p class="text-muted small mb-1">Jumlah Pertanyaan</p>
          <h3 class="fw-bold mb-1">{{ number_format($summary['pertanyaan']) }}</h3>
          <p class="text-muted small mb-0">Dipakai untuk evaluasi preferensi siswa.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<section id="cara-kerja" class="row gy-4 mt-4">
  <div class="col-lg-5">
    <div class="public-card h-100">
      <div class="card-body">
        <div class="section-eyebrow mb-3">Cara Kerja</div>
        <h2 class="fw-bold mb-3">Objektif, efisien, dan siap dipakai untuk demo.</h2>
        <p class="text-muted mb-0">
          Arah.in dirancang sebagai solusi digital untuk membantu calon mahasiswa dalam menentukan pilihan program studi secara lebih objektif. Sistem memanfaatkan perhitungan metode AHP untuk menentukan bobot kriteria dan metode TOPSIS untuk menghasilkan ranking rekomendasi program studi.
        </p>
      </div>
    </div>
  </div>
  <div class="col-lg-7">
    <div class="public-card h-100">
      <div class="card-body">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
          <div>
            <h4 class="fw-bold mb-1">Ringkasan Sistem</h4>
            <p class="text-muted mb-0">Komposisi data aktif yang mendukung proses rekomendasi.</p>
          </div>
        </div>
        <div class="chart-container">
          <canvas id="summaryChart"></canvas>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection

@push('styles')
<style>
  .hero-gradient {
    min-height: 440px;
    background:
      radial-gradient(circle at 20% 15%, rgba(255, 255, 255, 0.28), transparent 12rem),
      linear-gradient(135deg, #4F46E5, #8B5CF6);
    border-radius: 20px;
  }

  .glass-card {
    padding: 1rem;
    border: 1px solid rgba(255, 255, 255, 0.22);
    border-radius: 1rem;
    background: rgba(255, 255, 255, 0.12);
    backdrop-filter: blur(10px);
  }

  .mini-dot {
    width: 0.85rem;
    height: 0.85rem;
    border-radius: 999px;
    background: #ffffff;
    box-shadow: 0 0 0 0.45rem rgba(255, 255, 255, 0.14);
    flex: 0 0 auto;
  }

  @media (max-width: 767.98px) {
    .display-4 {
      font-size: 2.4rem;
    }

    .hero-gradient {
      min-height: auto;
    }
  }
</style>
@endpush

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('summaryChart');
    if (!ctx) return;

    const labels = ['Siswa', 'Prodi', 'Mapel', 'Pertanyaan'];
    const data = [
      {{ $summary['siswa'] }},
      {{ $summary['prodi'] }},
      {{ $summary['mapel'] }},
      {{ $summary['pertanyaan'] }}
    ];

    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: labels,
        datasets: [{
          label: 'Ringkasan Data',
          data: data,
          backgroundColor: ['#4F46E5', '#6366F1', '#8B5CF6', '#A78BFA'],
          borderRadius: 14,
          barThickness: 34
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false },
          tooltip: { callbacks: { label: function(context) { return context.dataset.label + ': ' + context.formattedValue; } } }
        },
        scales: {
          x: { grid: { display: false }, ticks: { color: '#64748B' } },
          y: { beginAtZero: true, grid: { color: '#E2E8F0' }, ticks: { color: '#64748B' } }
        }
      }
    });
  });
</script>
@endpush
