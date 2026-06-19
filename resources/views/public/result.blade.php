@extends('layouts.public')

@section('content')
<div class="row justify-content-center py-4">
  <div class="col-lg-10">
    <div class="public-card">
      <div class="card-body">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-start gap-3 mb-4">
          <div>
            <div class="section-eyebrow mb-2">Hasil Rekomendasi</div>
            <h2 class="fw-bold mb-2">Arah prodi terbaik untuk {{ $siswa->nama }}</h2>
            <p class="text-muted mb-0">Berikut tiga program studi teratas berdasarkan perhitungan preferensi.</p>
          </div>
          <div class="result-badge">
            <i data-lucide="id-card" width="18" height="18"></i>
            NISN: {{ $siswa->nisn }}
          </div>
        </div>

        <div class="row row-cols-1 row-cols-md-3 g-3 mb-4">
          @foreach($top3 as $r)
            @php $prodi = App\Models\Prodi::find($r['id_prodi']); @endphp
            <div class="col">
              <div class="recommend-card h-100">
                <div class="d-flex justify-content-between align-items-center mb-4">
                  <span class="rank-pill">#{{ $loop->iteration }}</span>
                  <i data-lucide="sparkles" width="20" height="20"></i>
                </div>
                <h5 class="fw-bold mb-3">{{ $prodi->nama_prodi ?? 'Prodi tidak ditemukan' }}</h5>
                <p class="text-muted mb-2">Skor preferensi</p>
                <p class="h3 fw-bold mb-0">{{ number_format($r['nilai_preferensi'], 4) }}</p>
              </div>
            </div>
          @endforeach
        </div>

        @php
          $criteria = $calculation['criteria'];
          $rapor = $siswa->nilaiRapor;
          $raporAverage = $rapor ? $rapor->average() : null;
          $bestResult = $results[0] ?? null;
          $bestProdi = $bestResult ? ($prodis[$bestResult['id_prodi']] ?? null) : null;
          $formatNumber = fn($value, $decimals = 4) => number_format((float) $value, $decimals);
        @endphp

        <div class="detail-panel mb-4">
          <div class="d-flex flex-column flex-lg-row justify-content-between align-items-start gap-3 mb-3">
            <div>
              <div class="section-eyebrow mb-2">Transparansi Perhitungan</div>
              <h4 class="fw-bold mb-1">Detail Perhitungan</h4>
              <p class="text-muted mb-0">Buka setiap tahap untuk melihat bagaimana data siswa diproses menjadi ranking rekomendasi.</p>
            </div>
          </div>

          <div class="accordion calculation-accordion" id="calculationAccordion">
            <div class="accordion-item">
              <h2 class="accordion-header" id="headingWeights">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseWeights" aria-expanded="true" aria-controls="collapseWeights">
                  1. Bobot Kriteria (Hasil AHP)
                </button>
              </h2>
              <div id="collapseWeights" class="accordion-collapse collapse show" aria-labelledby="headingWeights" data-bs-parent="#calculationAccordion">
                <div class="accordion-body">
                  <p class="text-muted">Bobot ini menunjukkan tingkat kepentingan setiap kriteria berdasarkan preferensi AHP yang tersimpan di sistem.</p>
                  <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                      <thead>
                        <tr>
                          <th>Kriteria</th>
                          <th class="text-end">Bobot</th>
                        </tr>
                      </thead>
                      <tbody>
                        @foreach($criteria as $index => $criterion)
                          <tr>
                            <td>{{ $criterion }}</td>
                            <td class="text-end">{{ $formatNumber($weights[$index]) }}</td>
                          </tr>
                        @endforeach
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>

            <div class="accordion-item">
              <h2 class="accordion-header" id="headingStudentData">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseStudentData" aria-expanded="false" aria-controls="collapseStudentData">
                  2. Ringkasan Data Siswa
                </button>
              </h2>
              <div id="collapseStudentData" class="accordion-collapse collapse" aria-labelledby="headingStudentData" data-bs-parent="#calculationAccordion">
                <div class="accordion-body">
                  <p class="text-muted">Ringkasan berikut adalah data utama siswa yang menjadi dasar pembentukan nilai pada matriks keputusan TOPSIS.</p>
                  <div class="table-responsive mb-3">
                    <table class="table table-hover align-middle mb-0">
                      <tbody>
                        <tr><th>Nama</th><td>{{ $siswa->nama }}</td></tr>
                        <tr><th>NISN/NIS</th><td>{{ $siswa->nisn }}</td></tr>
                        <tr><th>Asal Sekolah</th><td>{{ $siswa->asal_sekolah ?: '-' }}</td></tr>
                        <tr><th>Asal Jurusan</th><td>{{ $siswa->asal_jurusan ?: '-' }}</td></tr>
                        <tr><th>Rata-rata Rapor</th><td>{{ $raporAverage === null ? '-' : $formatNumber($raporAverage, 2) }}</td></tr>
                        <tr><th>Data Nilai Mapel Pendukung</th><td>{{ $siswa->nilaiMapel->count() }} data mapel</td></tr>
                        <tr><th>Jawaban Kuesioner</th><td>{{ $siswa->jawabanKuesioner->count() }} jawaban</td></tr>
                      </tbody>
                    </table>
                  </div>
                  @if($rapor)
                    <div class="table-responsive">
                      <table class="table table-hover align-middle mb-0">
                        <thead>
                          <tr>
                            <th>Semester 1</th>
                            <th>Semester 2</th>
                            <th>Semester 3</th>
                            <th>Semester 4</th>
                            <th>Semester 5</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                            <td>{{ $formatNumber($rapor->semester_1, 2) }}</td>
                            <td>{{ $formatNumber($rapor->semester_2, 2) }}</td>
                            <td>{{ $formatNumber($rapor->semester_3, 2) }}</td>
                            <td>{{ $formatNumber($rapor->semester_4, 2) }}</td>
                            <td>{{ $formatNumber($rapor->semester_5, 2) }}</td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                  @endif
                </div>
              </div>
            </div>

            <div class="accordion-item">
              <h2 class="accordion-header" id="headingDecision">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseDecision" aria-expanded="false" aria-controls="collapseDecision">
                  3. Matriks Keputusan TOPSIS
                </button>
              </h2>
              <div id="collapseDecision" class="accordion-collapse collapse" aria-labelledby="headingDecision" data-bs-parent="#calculationAccordion">
                <div class="accordion-body">
                  <p class="text-muted">Matriks keputusan berisi nilai setiap program studi terhadap kriteria penilaian. Nilai kosong telah diisi menggunakan rata-rata kolom seperti proses TOPSIS yang berjalan.</p>
                  @include('public.partials.topsis-matrix-table', ['rows' => $calculation['decision_matrix'], 'criteria' => $criteria, 'prodis' => $prodis, 'formatNumber' => $formatNumber])
                </div>
              </div>
            </div>

            <div class="accordion-item">
              <h2 class="accordion-header" id="headingNormalized">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseNormalized" aria-expanded="false" aria-controls="collapseNormalized">
                  4. Matriks Normalisasi
                </button>
              </h2>
              <div id="collapseNormalized" class="accordion-collapse collapse" aria-labelledby="headingNormalized" data-bs-parent="#calculationAccordion">
                <div class="accordion-body">
                  <p class="text-muted">Setiap nilai dibagi dengan akar jumlah kuadrat pada kriterianya agar nilai antar kriteria berada pada skala yang sebanding.</p>
                  @include('public.partials.topsis-matrix-table', ['rows' => $calculation['normalized_matrix'], 'criteria' => $criteria, 'prodis' => $prodis, 'formatNumber' => $formatNumber])
                </div>
              </div>
            </div>

            <div class="accordion-item">
              <h2 class="accordion-header" id="headingWeighted">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseWeighted" aria-expanded="false" aria-controls="collapseWeighted">
                  5. Matriks Normalisasi Terbobot
                </button>
              </h2>
              <div id="collapseWeighted" class="accordion-collapse collapse" aria-labelledby="headingWeighted" data-bs-parent="#calculationAccordion">
                <div class="accordion-body">
                  <p class="text-muted">Matriks normalisasi dikalikan dengan bobot AHP sehingga kriteria yang lebih penting memiliki pengaruh lebih besar.</p>
                  @include('public.partials.topsis-matrix-table', ['rows' => $calculation['weighted_matrix'], 'criteria' => $criteria, 'prodis' => $prodis, 'formatNumber' => $formatNumber])
                </div>
              </div>
            </div>

            <div class="accordion-item">
              <h2 class="accordion-header" id="headingIdeal">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseIdeal" aria-expanded="false" aria-controls="collapseIdeal">
                  6. Solusi Ideal Positif dan Negatif
                </button>
              </h2>
              <div id="collapseIdeal" class="accordion-collapse collapse" aria-labelledby="headingIdeal" data-bs-parent="#calculationAccordion">
                <div class="accordion-body">
                  <p class="text-muted">Solusi ideal positif adalah nilai terbaik pada setiap kriteria, sedangkan solusi ideal negatif adalah nilai terendah pada setiap kriteria.</p>
                  <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                      <thead>
                        <tr>
                          <th>Solusi Ideal</th>
                          @foreach($criteria as $criterion)
                            <th class="text-end">{{ $criterion }}</th>
                          @endforeach
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <td>Positif (A+)</td>
                          @foreach($calculation['ideal_positive'] as $value)
                            <td class="text-end">{{ $formatNumber($value) }}</td>
                          @endforeach
                        </tr>
                        <tr>
                          <td>Negatif (A-)</td>
                          @foreach($calculation['ideal_negative'] as $value)
                            <td class="text-end">{{ $formatNumber($value) }}</td>
                          @endforeach
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>

            <div class="accordion-item">
              <h2 class="accordion-header" id="headingDistance">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseDistance" aria-expanded="false" aria-controls="collapseDistance">
                  7. Nilai D+ dan D- Setiap Program Studi
                </button>
              </h2>
              <div id="collapseDistance" class="accordion-collapse collapse" aria-labelledby="headingDistance" data-bs-parent="#calculationAccordion">
                <div class="accordion-body">
                  <p class="text-muted">D+ menunjukkan jarak program studi dari solusi ideal positif. D- menunjukkan jarak dari solusi ideal negatif.</p>
                  <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                      <thead>
                        <tr>
                          <th>Program Studi</th>
                          <th class="text-end">D+</th>
                          <th class="text-end">D-</th>
                        </tr>
                      </thead>
                      <tbody>
                        @foreach($matrix as $id => $row)
                          <tr>
                            <td>{{ $prodis[$id]->nama_prodi ?? 'Prodi #'.$id }}</td>
                            <td class="text-end">{{ $formatNumber($calculation['distance_positive'][$id]) }}</td>
                            <td class="text-end">{{ $formatNumber($calculation['distance_negative'][$id]) }}</td>
                          </tr>
                        @endforeach
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>

            <div class="accordion-item">
              <h2 class="accordion-header" id="headingPreference">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePreference" aria-expanded="false" aria-controls="collapsePreference">
                  8. Nilai Preferensi TOPSIS Setiap Program Studi
                </button>
              </h2>
              <div id="collapsePreference" class="accordion-collapse collapse" aria-labelledby="headingPreference" data-bs-parent="#calculationAccordion">
                <div class="accordion-body">
                  <p class="text-muted">Nilai preferensi dihitung dari D- dibagi total D+ dan D-. Semakin besar nilainya, semakin baik alternatif tersebut.</p>
                  <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                      <thead>
                        <tr>
                          <th>Program Studi</th>
                          <th class="text-end">Nilai Preferensi</th>
                        </tr>
                      </thead>
                      <tbody>
                        @foreach($calculation['preferences'] as $id => $value)
                          <tr>
                            <td>{{ $prodis[$id]->nama_prodi ?? 'Prodi #'.$id }}</td>
                            <td class="text-end">{{ $formatNumber($value) }}</td>
                          </tr>
                        @endforeach
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>

            <div class="accordion-item">
              <h2 class="accordion-header" id="headingRanking">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseRanking" aria-expanded="false" aria-controls="collapseRanking">
                  9. Ranking Akhir Seluruh Program Studi
                </button>
              </h2>
              <div id="collapseRanking" class="accordion-collapse collapse" aria-labelledby="headingRanking" data-bs-parent="#calculationAccordion">
                <div class="accordion-body">
                  <p class="text-muted">Ranking akhir diurutkan dari nilai preferensi terbesar hingga terkecil.</p>
                  <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                      <thead>
                        <tr>
                          <th class="text-center">Ranking</th>
                          <th>Program Studi</th>
                          <th class="text-end">Nilai Preferensi</th>
                        </tr>
                      </thead>
                      <tbody>
                        @foreach($results as $result)
                          <tr>
                            <td class="text-center"><span class="rank-pill">#{{ $result['ranking'] }}</span></td>
                            <td>{{ $prodis[$result['id_prodi']]->nama_prodi ?? 'Prodi #'.$result['id_prodi'] }}</td>
                            <td class="text-end">{{ $formatNumber($result['nilai_preferensi']) }}</td>
                          </tr>
                        @endforeach
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>

            <div class="accordion-item">
              <h2 class="accordion-header" id="headingConclusion">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseConclusion" aria-expanded="false" aria-controls="collapseConclusion">
                  10. Kesimpulan Rekomendasi
                </button>
              </h2>
              <div id="collapseConclusion" class="accordion-collapse collapse" aria-labelledby="headingConclusion" data-bs-parent="#calculationAccordion">
                <div class="accordion-body">
                  @if($bestResult && $bestProdi)
                    <p class="text-muted mb-0">
                      Berdasarkan bobot AHP dan perhitungan TOPSIS, program studi dengan nilai preferensi tertinggi untuk {{ $siswa->nama }} adalah <strong>{{ $bestProdi->nama_prodi }}</strong> dengan skor <strong>{{ $formatNumber($bestResult['nilai_preferensi']) }}</strong>. Tiga rekomendasi teratas tetap ditampilkan pada bagian utama halaman ini.
                    </p>
                  @else
                    <p class="text-muted mb-0">Belum ada kesimpulan karena data rekomendasi belum tersedia.</p>
                  @endif
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="d-flex flex-column flex-sm-row gap-2">
          <a href="{{ route('home') }}" class="btn btn-primary">Kembali ke Beranda</a>
          <a href="{{ route('siswa.create') }}" class="btn btn-outline-secondary">Isi Ulang Data</a>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('styles')
<style>
  .result-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    padding: 0.75rem 1rem;
    border-radius: 999px;
    color: #4F46E5;
    background: #eef2ff;
    font-weight: 700;
  }

  .recommend-card {
    padding: 1.25rem;
    border: 1px solid #e0e7ff;
    border-radius: 20px;
    background: linear-gradient(180deg, #ffffff 0%, #f8faff 100%);
    transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
  }

  .recommend-card:hover {
    transform: translateY(-2px);
    border-color: #8B5CF6;
    box-shadow: 0 20px 45px rgba(79, 70, 229, 0.12);
  }

  .recommend-card i {
    color: #8B5CF6;
  }

  .rank-pill {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 2.35rem;
    height: 2.35rem;
    padding: 0 0.7rem;
    border-radius: 999px;
    color: #ffffff;
    background: linear-gradient(135deg, #4F46E5, #8B5CF6);
    font-weight: 800;
  }

  .detail-panel {
    padding: 1.25rem;
    border: 1px solid #e0e7ff;
    border-radius: 20px;
    background: #ffffff;
  }

  .calculation-accordion {
    border-radius: 20px;
    overflow: hidden;
  }

  .calculation-accordion .accordion-item {
    border-color: #e2e8f0;
  }

  .calculation-accordion .accordion-button {
    color: #0F172A;
    background: #ffffff;
    font-weight: 700;
    box-shadow: none;
  }

  .calculation-accordion .accordion-button:not(.collapsed) {
    color: #4F46E5;
    background: #eef2ff;
  }

  .calculation-accordion .accordion-button:focus {
    border-color: #c7d2fe;
    box-shadow: 0 0 0 0.2rem rgba(79, 70, 229, 0.12);
  }

  .calculation-accordion .accordion-body {
    background: #ffffff;
  }

  .detail-panel .table {
    border-color: #e2e8f0;
    color: #0F172A;
  }

  .detail-panel .table thead th,
  .detail-panel .table tbody th {
    color: #334155;
    background: #f8fafc;
    font-weight: 700;
  }

  .detail-panel .table th,
  .detail-panel .table td {
    padding: 0.85rem 0.95rem;
    border-color: #e2e8f0;
    vertical-align: middle;
  }

  .detail-panel .table-hover tbody tr:hover {
    background: #eef2ff;
  }

  @media (max-width: 575.98px) {
    .detail-panel {
      padding: 0.9rem;
    }

    .calculation-accordion .accordion-button {
      padding: 0.95rem;
      font-size: 0.92rem;
    }
  }
</style>
@endpush
