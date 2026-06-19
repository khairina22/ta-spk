@extends('layouts.admin')

@push('styles')
<style>
  .ahp-detail-card {
    border-radius: 20px;
  }

  .ahp-detail-accordion {
    border-radius: 20px;
    overflow: hidden;
  }

  .ahp-detail-accordion .accordion-item {
    border-color: #e2e8f0;
  }

  .ahp-detail-accordion .accordion-button {
    color: #0F172A;
    background: #ffffff;
    font-weight: 700;
    box-shadow: none;
  }

  .ahp-detail-accordion .accordion-button:not(.collapsed) {
    color: #4F46E5;
    background: #eef2ff;
  }

  .ahp-detail-accordion .accordion-button:focus {
    border-color: #c7d2fe;
    box-shadow: 0 0 0 0.2rem rgba(79, 70, 229, 0.12);
  }

  .ahp-detail-card .table thead th,
  .ahp-detail-card .table tbody th {
    color: #334155;
    background: #f8fafc;
    font-weight: 700;
  }

  .ahp-detail-card .table th,
  .ahp-detail-card .table td {
    padding: 0.85rem 0.95rem;
    border-color: #e2e8f0;
    vertical-align: middle;
  }

  .ahp-detail-card .table-hover tbody tr:hover {
    background: #eef2ff;
  }
</style>
@endpush

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-3 mb-4">
  <div>
    <h4 class="mb-1">Edit Preferensi AHP</h4>
    <p class="text-muted mb-0">Tentukan bobot kriteria menggunakan matriks perbandingan berpasangan.</p>
  </div>
  <a href="{{ route('admin.preferensi.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
</div>
<div class="card shadow-sm mb-4">
  <div class="card-body">
    <p class="mb-3">Isi nilai atas diagonal untuk menentukan tingkat kepentingan antar kriteria. Nilai kebalikan akan terisi otomatis.</p>
    <div class="row row-cols-1 row-cols-md-3 g-2 mb-4">
      <div class="col"><span class="badge bg-primary">1</span> = sama penting</div>
      <div class="col"><span class="badge bg-primary">3</span> = sedikit lebih penting</div>
      <div class="col"><span class="badge bg-primary">5</span> = lebih penting</div>
      <div class="col"><span class="badge bg-primary">7</span> = sangat penting</div>
      <div class="col"><span class="badge bg-primary">9</span> = mutlak lebih penting</div>
      <div class="col"><span class="badge bg-secondary">0.333</span> = kebalikan 3</div>
      <div class="col"><span class="badge bg-secondary">0.2</span> = kebalikan 5</div>
      <div class="col"><span class="badge bg-secondary">0.143</span> = kebalikan 7</div>
      <div class="col"><span class="badge bg-secondary">0.111</span> = kebalikan 9</div>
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

    <form method="POST" action="{{ route('admin.preferensi.update') }}" class="needs-validation" novalidate>
      @csrf
      <div class="table-responsive">
        <table class="table table-bordered text-center align-middle mb-4">
          <thead class="table-light">
            <tr>
              <th class="w-25">Kriteria</th>
              <th>Nilai Rapor</th>
              <th>Mapel Pendukung</th>
              <th>Kuesioner</th>
            </tr>
          </thead>
          <tbody>
            @php
              $a01 = old('matrix.0.1', 1);
              $a02 = old('matrix.0.2', 1);
              $a12 = old('matrix.1.2', 1);
              $r01 = number_format(1 / max(0.000001, $a01), 3, '.', '');
              $r02 = number_format(1 / max(0.000001, $a02), 3, '.', '');
              $r12 = number_format(1 / max(0.000001, $a12), 3, '.', '');
              $options = [1 => '1', 3 => '3', 5 => '5', 7 => '7', 9 => '9'];
            @endphp
            <tr>
              <td class="text-start">Nilai Rapor</td>
              <td><input type="text" class="form-control" value="1" readonly></td>
              <td>
                <select name="matrix[0][1]" class="form-select pairwise-input" data-row="0" data-col="1" required>
                  @foreach($options as $value => $label)
                    <option value="{{ $value }}" {{ (string)$a01 === (string)$value ? 'selected' : '' }}>{{ $label }}</option>
                  @endforeach
                </select>
              </td>
              <td>
                <select name="matrix[0][2]" class="form-select pairwise-input" data-row="0" data-col="2" required>
                  @foreach($options as $value => $label)
                    <option value="{{ $value }}" {{ (string)$a02 === (string)$value ? 'selected' : '' }}>{{ $label }}</option>
                  @endforeach
                </select>
              </td>
            </tr>
            <tr>
              <td class="text-start">Mapel Pendukung</td>
              <td><input type="text" class="form-control" name="matrix[1][0]" value="{{ $r01 }}" readonly data-row="1" data-col="0"></td>
              <td><input type="text" class="form-control" value="1" readonly></td>
              <td>
                <select name="matrix[1][2]" class="form-select pairwise-input" data-row="1" data-col="2" required>
                  @foreach($options as $value => $label)
                    <option value="{{ $value }}" {{ (string)$a12 === (string)$value ? 'selected' : '' }}>{{ $label }}</option>
                  @endforeach
                </select>
              </td>
            </tr>
            <tr>
              <td class="text-start">Kuesioner</td>
              <td><input type="text" class="form-control" name="matrix[2][0]" value="{{ $r02 }}" readonly data-row="2" data-col="0"></td>
              <td><input type="text" class="form-control" name="matrix[2][1]" value="{{ $r12 }}" readonly data-row="2" data-col="1"></td>
              <td><input type="text" class="form-control" value="1" readonly></td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="d-flex gap-2">
        <button class="btn btn-primary">Hitung dan Simpan</button>
        <a href="{{ route('admin.preferensi.index') }}" class="btn btn-outline-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>

@if(session('ahp_result') || $prefs->count())
  <div class="card shadow-sm mb-4">
    <div class="card-body">
      <h5 class="mb-3">Hasil Perhitungan AHP</h5>
      @if(session('ahp_result'))
        @php $result = session('ahp_result'); $status = session('ahp_status', ''); @endphp
        <div class="row g-3 mb-3">
          <div class="col-md-4">
            <div class="card border-secondary h-100">
              <div class="card-body">
                <h6 class="card-title">Bobot Kriteria</h6>
                <ul class="list-unstyled mb-0">
                  <li>Nilai Rapor: {{ number_format($result['weights'][0], 4) }}</li>
                  <li>Mapel Pendukung: {{ number_format($result['weights'][1], 4) }}</li>
                  <li>Kuesioner: {{ number_format($result['weights'][2], 4) }}</li>
                </ul>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card border-secondary h-100">
              <div class="card-body">
                <h6 class="card-title">Konsistensi</h6>
                <ul class="list-unstyled mb-0">
                  <li>λ max: {{ number_format($result['lambda_max'], 4) }}</li>
                  <li>CI: {{ number_format($result['ci'], 4) }}</li>
                  <li>CR: {{ number_format($result['cr'], 4) }}</li>
                </ul>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card {{ $status === 'Konsisten' ? 'border-success' : 'border-warning' }} h-100">
              <div class="card-body">
                <h6 class="card-title">Status</h6>
                <p class="fs-5 mb-0 {{ $status === 'Konsisten' ? 'text-success' : 'text-warning' }}">{{ $status }}</p>
                @if($status !== 'Konsisten')
                  <p class="small text-muted">Data tidak disimpan karena CR harus ≤ 0.1.</p>
                @endif
              </div>
            </div>
          </div>
        </div>
      @endif

      @if($prefs->count())
        @if(isset($result))
        <div class="card border-0 shadow-sm mb-4 ahp-detail-card">
          <div class="card-body">
            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-start gap-3 mb-4">
              <div>
                <div class="section-eyebrow mb-2">Transparansi AHP</div>
                <h5 class="mb-1">Detail Perhitungan AHP</h5>
                <p class="text-muted mb-0">Detail ini membantu admin melihat proses pembentukan bobot kriteria sebelum digunakan pada perhitungan TOPSIS.</p>
              </div>
              <span class="badge {{ $result['cr'] <= 0.10 ? 'bg-success' : 'bg-danger' }} px-3 py-2 rounded-pill">
                {{ $result['cr'] <= 0.10 ? 'Konsisten' : 'Tidak Konsisten' }}
              </span>
            </div>

            @php
              $ahpCriteria = ['Nilai Rapor', 'Mapel Pendukung', 'Kuesioner'];
              $formatAhp = fn($value, $decimals = 4) => number_format((float) $value, $decimals);
              $ahpMatrix = $result['matrix'] ?? null;
              $ahpNormalized = $result['normalized'] ?? null;
              $ahpRi = $result['ri'] ?? 0.58;
            @endphp

            <div class="accordion ahp-detail-accordion" id="ahpDetailAccordion">
              <div class="accordion-item">
                <h2 class="accordion-header" id="ahpHeadingMatrix">
                  <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#ahpCollapseMatrix" aria-expanded="true" aria-controls="ahpCollapseMatrix">
                    1. Matriks Perbandingan Berpasangan
                  </button>
                </h2>
                <div id="ahpCollapseMatrix" class="accordion-collapse collapse show" aria-labelledby="ahpHeadingMatrix" data-bs-parent="#ahpDetailAccordion">
                  <div class="accordion-body">
                    <p class="text-muted">Matriks ini berisi nilai perbandingan antar kriteria. Nilai kebalikannya otomatis mengikuti aturan matriks perbandingan berpasangan AHP.</p>
                    @if($ahpMatrix)
                      <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                          <thead>
                            <tr>
                              <th>Kriteria</th>
                              @foreach($ahpCriteria as $criterion)
                                <th class="text-end">{{ $criterion }}</th>
                              @endforeach
                            </tr>
                          </thead>
                          <tbody>
                            @foreach($ahpMatrix as $rowIndex => $row)
                              <tr>
                                <th>{{ $ahpCriteria[$rowIndex] ?? 'Kriteria '.($rowIndex + 1) }}</th>
                                @foreach($row as $value)
                                  <td class="text-end">{{ $formatAhp($value) }}</td>
                                @endforeach
                              </tr>
                            @endforeach
                          </tbody>
                        </table>
                      </div>
                    @else
                      <p class="text-muted mb-0">Detail matriks akan tersedia setelah preferensi dihitung dan disimpan kembali.</p>
                    @endif
                  </div>
                </div>
              </div>

              <div class="accordion-item">
                <h2 class="accordion-header" id="ahpHeadingNormalized">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#ahpCollapseNormalized" aria-expanded="false" aria-controls="ahpCollapseNormalized">
                    2. Matriks Normalisasi
                  </button>
                </h2>
                <div id="ahpCollapseNormalized" class="accordion-collapse collapse" aria-labelledby="ahpHeadingNormalized" data-bs-parent="#ahpDetailAccordion">
                  <div class="accordion-body">
                    <p class="text-muted">Setiap nilai pada kolom dibagi dengan total kolomnya sehingga setiap kolom berada pada skala yang sebanding.</p>
                    @if($ahpNormalized)
                      <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                          <thead>
                            <tr>
                              <th>Kriteria</th>
                              @foreach($ahpCriteria as $criterion)
                                <th class="text-end">{{ $criterion }}</th>
                              @endforeach
                            </tr>
                          </thead>
                          <tbody>
                            @foreach($ahpNormalized as $rowIndex => $row)
                              <tr>
                                <th>{{ $ahpCriteria[$rowIndex] ?? 'Kriteria '.($rowIndex + 1) }}</th>
                                @foreach($row as $value)
                                  <td class="text-end">{{ $formatAhp($value) }}</td>
                                @endforeach
                              </tr>
                            @endforeach
                          </tbody>
                        </table>
                      </div>
                    @else
                      <p class="text-muted mb-0">Detail normalisasi akan tersedia setelah preferensi dihitung dan disimpan kembali.</p>
                    @endif
                  </div>
                </div>
              </div>

              <div class="accordion-item">
                <h2 class="accordion-header" id="ahpHeadingWeights">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#ahpCollapseWeights" aria-expanded="false" aria-controls="ahpCollapseWeights">
                    3. Bobot Prioritas (Eigen Vector)
                  </button>
                </h2>
                <div id="ahpCollapseWeights" class="accordion-collapse collapse" aria-labelledby="ahpHeadingWeights" data-bs-parent="#ahpDetailAccordion">
                  <div class="accordion-body">
                    <p class="text-muted">Bobot prioritas diperoleh dari rata-rata baris pada matriks normalisasi dan menjadi bobot akhir setiap kriteria.</p>
                    <div class="table-responsive">
                      <table class="table table-hover align-middle mb-0">
                        <thead>
                          <tr>
                            <th>Kriteria</th>
                            <th class="text-end">Bobot Prioritas</th>
                          </tr>
                        </thead>
                        <tbody>
                          @foreach($ahpCriteria as $index => $criterion)
                            <tr>
                              <td>{{ $criterion }}</td>
                              <td class="text-end">{{ $formatAhp($result['weights'][$index] ?? 0) }}</td>
                            </tr>
                          @endforeach
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>

              <div class="accordion-item">
                <h2 class="accordion-header" id="ahpHeadingConsistency">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#ahpCollapseConsistency" aria-expanded="false" aria-controls="ahpCollapseConsistency">
                    4. Perhitungan Konsistensi
                  </button>
                </h2>
                <div id="ahpCollapseConsistency" class="accordion-collapse collapse" aria-labelledby="ahpHeadingConsistency" data-bs-parent="#ahpDetailAccordion">
                  <div class="accordion-body">
                    <p class="text-muted">Konsistensi digunakan untuk memastikan nilai perbandingan tidak saling bertentangan secara berlebihan.</p>
                    <div class="table-responsive">
                      <table class="table table-hover align-middle mb-0">
                        <thead>
                          <tr>
                            <th>Komponen</th>
                            <th class="text-end">Nilai</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                            <td>&lambda; max</td>
                            <td class="text-end">{{ $formatAhp($result['lambda_max'] ?? 0) }}</td>
                          </tr>
                          <tr>
                            <td>CI (Consistency Index)</td>
                            <td class="text-end">{{ $formatAhp($result['ci'] ?? 0) }}</td>
                          </tr>
                          <tr>
                            <td>RI (Random Index)</td>
                            <td class="text-end">{{ $formatAhp($ahpRi) }}</td>
                          </tr>
                          <tr>
                            <td>CR (Consistency Ratio)</td>
                            <td class="text-end">{{ $formatAhp($result['cr'] ?? 0) }}</td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>

              <div class="accordion-item">
                <h2 class="accordion-header" id="ahpHeadingStatus">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#ahpCollapseStatus" aria-expanded="false" aria-controls="ahpCollapseStatus">
                    5. Status Konsistensi dan Penggunaan Bobot
                  </button>
                </h2>
                <div id="ahpCollapseStatus" class="accordion-collapse collapse" aria-labelledby="ahpHeadingStatus" data-bs-parent="#ahpDetailAccordion">
                  <div class="accordion-body">
                    <p class="mb-3">
                      Status konsistensi:
                      <span class="badge {{ $result['cr'] <= 0.10 ? 'bg-success' : 'bg-danger' }} px-3 py-2 rounded-pill">
                        {{ $result['cr'] <= 0.10 ? 'Konsisten' : 'Tidak Konsisten' }}
                      </span>
                    </p>
                    <p class="text-muted mb-0">Bobot hasil AHP ini akan digunakan sebagai bobot kriteria pada perhitungan TOPSIS untuk menentukan ranking rekomendasi program studi siswa.</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        @endif

        <h6 class="mb-3">Preferensi Tersimpan</h6>
        <div class="table-responsive">
          <table class="table table-sm table-bordered mb-0">
            <thead class="table-light"><tr><th>Kriteria</th><th class="text-end">Bobot Tersimpan</th></tr></thead>
            <tbody>
              @foreach($prefs as $pref)
                <tr><td>{{ $pref->kriteria }}</td><td class="text-end">{{ number_format($pref->bobot, 4) }}</td></tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @endif
    </div>
  </div>
@endif

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const inputs = document.querySelectorAll('.pairwise-input');
    inputs.forEach(function (input) {
      input.addEventListener('change', function () {
        const row = this.dataset.row;
        const col = this.dataset.col;
        const value = parseFloat(this.value);
        if (!value || value <= 0) {
          return;
        }
        const reciprocal = (1 / value).toFixed(3);
        const target = document.querySelector(`input[data-row="${col}"][data-col="${row}"]`);
        if (target) {
          target.value = reciprocal;
        }
      });
    });
  });
</script>
@endsection
