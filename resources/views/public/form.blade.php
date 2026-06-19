@extends('layouts.public')

@section('content')
<style>
  .questionnaire-panel {
    background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
    border: 1px solid #e2e8f0;
    border-radius: 1rem;
    padding: 1rem;
  }

  .question-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 1rem;
    padding: 1.25rem;
    transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
  }

  .question-card:hover {
    border-color: #c7d2fe;
    box-shadow: 0 16px 35px rgba(15, 23, 42, 0.08);
    transform: translateY(-1px);
  }

  .question-card.is-question-invalid {
    border-color: #dc3545;
    box-shadow: 0 12px 30px rgba(220, 53, 69, 0.1);
  }

  .question-number {
    width: 2.25rem;
    height: 2.25rem;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 999px;
    background: #eef2ff;
    color: #4F46E5;
    font-weight: 700;
    flex: 0 0 auto;
  }

  .likert-options {
    display: grid;
    grid-template-columns: repeat(5, minmax(120px, 1fr));
    gap: 0.75rem;
  }

  .likert-input {
    position: absolute;
    opacity: 0;
    pointer-events: none;
  }

  .likert-label {
    min-height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 0.45rem;
    padding: 0.9rem 0.7rem;
    border: 1px solid #dbe4ef;
    border-radius: 0.85rem;
    background: #f8fafc;
    color: #334155;
    text-align: center;
    cursor: pointer;
    transition: background-color 0.18s ease, border-color 0.18s ease, box-shadow 0.18s ease, color 0.18s ease;
  }

  .likert-label:hover {
    border-color: #4F46E5;
    background: #eef6ff;
    color: #4F46E5;
    box-shadow: 0 10px 24px rgba(79, 70, 229, 0.12);
  }

  .likert-dot {
    width: 1.35rem;
    height: 1.35rem;
    border: 2px solid #94a3b8;
    border-radius: 50%;
    background: #ffffff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: border-color 0.18s ease, background-color 0.18s ease;
  }

  .likert-dot::after {
    content: "";
    width: 0.55rem;
    height: 0.55rem;
    border-radius: 50%;
    background: #ffffff;
    transform: scale(0);
    transition: transform 0.18s ease;
  }

  .likert-value {
    font-size: 0.78rem;
    font-weight: 700;
    color: #64748b;
  }

  .likert-text {
    font-size: 0.86rem;
    font-weight: 600;
    line-height: 1.25;
  }

  .likert-input:checked + .likert-label {
    border-color: #4F46E5;
    background: linear-gradient(135deg, #4F46E5, #8B5CF6);
    color: #ffffff;
    box-shadow: 0 14px 28px rgba(79, 70, 229, 0.2);
  }

  .likert-input:checked + .likert-label .likert-dot {
    border-color: #ffffff;
    background: rgba(255, 255, 255, 0.22);
  }

  .likert-input:checked + .likert-label .likert-dot::after {
    transform: scale(1);
  }

  .likert-input:checked + .likert-label .likert-value {
    color: rgba(255, 255, 255, 0.82);
  }

  .likert-input:focus-visible + .likert-label {
    outline: 3px solid rgba(79, 70, 229, 0.22);
    outline-offset: 2px;
  }

  .question-error {
    display: none;
  }

  .question-card.is-question-invalid .question-error {
    display: block;
  }

  @media (max-width: 991.98px) {
    .likert-options {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
  }

  @media (max-width: 575.98px) {
    .questionnaire-panel,
    .question-card {
      padding: 1rem;
    }

    .likert-options {
      grid-template-columns: 1fr;
      gap: 0.55rem;
    }

    .likert-label {
      flex-direction: row;
      justify-content: flex-start;
      text-align: left;
      padding: 0.8rem;
    }

    .likert-value {
      min-width: 1.25rem;
      text-align: center;
    }
  }
</style>
<div class="row justify-content-center">
  <div class="col-lg-10">
    <div class="public-card">
      <div class="card-body">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-3 mb-4">
          <div>
            <div class="section-eyebrow mb-2">Arah.in Assessment</div>
            <h3 class="fw-bold mb-1">Form Data Siswa</h3>
            <p class="text-muted mb-0">Lengkapi informasi diri, nilai rapor, nilai mapel pendukung, dan kuesioner untuk mendapatkan rekomendasi prodi yang sesuai.</p>
          </div>
          <a href="{{ route('home') }}" class="btn btn-outline-secondary">Kembali</a>
        </div>

        <form method="POST" action="{{ route('siswa.store') }}" class="needs-validation" novalidate>
          @csrf
          <div class="row g-3 mb-4">
            <div class="col-md-6">
              <label class="form-label">Nama</label>
              <input name="nama" value="{{ old('nama') }}" class="form-control {{ $errors->has('nama') ? 'is-invalid' : '' }}" required>
              @error('nama')
                <div class="invalid-feedback">{{ $message }}</div>
              @else
                <div class="invalid-feedback">Nama wajib diisi.</div>
              @enderror
            </div>
            <div class="col-md-6">
              <label class="form-label">NISN / NIS</label>
              <input name="nisn" value="{{ old('nisn') }}" class="form-control {{ $errors->has('nisn') ? 'is-invalid' : '' }}" required>
              @error('nisn')
                <div class="invalid-feedback">{{ $message }}</div>
              @else
                <div class="invalid-feedback">NISN atau NIS wajib diisi.</div>
              @enderror
            </div>
            <div class="col-md-6">
              <label class="form-label">Asal Sekolah</label>
              <input name="asal_sekolah" value="{{ old('asal_sekolah') }}" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label">Asal Jurusan</label>
              <input name="asal_jurusan" value="{{ old('asal_jurusan') }}" class="form-control">
            </div>
          </div>

          <div class="mb-4">
            <h5 class="mb-2">Nilai Rapor</h5>
            <p class="text-muted small">Isi nilai rata-rata semester 1 sampai 5.</p>
            <div class="row g-3">
              @for($i=1;$i<=5;$i++)
                <div class="col-sm-6 col-lg-4">
                  <label class="form-label">Semester {{ $i }}</label>
                  <input name="semester_{{ $i }}" value="{{ old('semester_'.$i) }}" type="number" step="0.01" class="form-control {{ $errors->has('semester_'.$i) ? 'is-invalid' : '' }}" required>
                  @error('semester_'.$i)
                    <div class="invalid-feedback">{{ $message }}</div>
                  @else
                    <div class="invalid-feedback">Nilai semester wajib diisi.</div>
                  @enderror
                </div>
              @endfor
            </div>
          </div>

          <div class="mb-4">
            <h5 class="mb-2">Nilai Mapel Pendukung</h5>
            <p class="text-muted small">Isi nilai semester 3-5 hanya untuk mapel pendukung yang Anda miliki.</p>
            @php $mapels = App\Models\Mapel::all(); @endphp
            <div class="table-responsive border rounded">
              <table class="table table-bordered mb-0">
                <thead class="table-light">
                  <tr>
                    <th>Mapel</th>
                    <th class="text-center">S3</th>
                    <th class="text-center">S4</th>
                    <th class="text-center">S5</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($mapels as $m)
                    <tr>
                      <td class="align-middle">{{ $m->nama_mapel }}</td>
                      <td><input name="mapel[{{ $m->id }}][3]" value="{{ old('mapel.'.$m->id.'.3') }}" type="number" step="0.01" class="form-control form-control-sm"></td>
                      <td><input name="mapel[{{ $m->id }}][4]" value="{{ old('mapel.'.$m->id.'.4') }}" type="number" step="0.01" class="form-control form-control-sm"></td>
                      <td><input name="mapel[{{ $m->id }}][5]" value="{{ old('mapel.'.$m->id.'.5') }}" type="number" step="0.01" class="form-control form-control-sm"></td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          </div>

          <div class="mb-4">
            @php
              $questions = App\Models\PertanyaanKuesioner::all();
              $answerLabels = [
                1 => 'Sangat Tidak Setuju',
                2 => 'Tidak Setuju',
                3 => 'Netral',
                4 => 'Setuju',
                5 => 'Sangat Setuju',
              ];
              $answeredCount = collect(old('jawaban', []))->filter(fn($value) => $value !== null && $value !== '')->count();
              $totalQuestions = $questions->count();
              $progressPercent = $totalQuestions > 0 ? round(($answeredCount / $totalQuestions) * 100) : 0;
            @endphp
            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-start gap-3 mb-3">
              <div>
                <h5 class="mb-1">Kuesioner</h5>
                <p class="text-muted small mb-0">Pilih tingkat persetujuan untuk setiap pernyataan.</p>
              </div>
              <div class="text-lg-end w-100" style="max-width: 320px;">
                <div class="d-flex justify-content-between align-items-center small fw-semibold mb-2">
                  <span>Progress jawaban</span>
                  <span id="questionnaireProgressText">{{ $answeredCount }} dari {{ $totalQuestions }} pertanyaan telah dijawab</span>
                </div>
                <div class="progress" style="height: 0.55rem;">
                  <div id="questionnaireProgressBar" class="progress-bar" role="progressbar" style="width: {{ $progressPercent }}%;" aria-valuenow="{{ $answeredCount }}" aria-valuemin="0" aria-valuemax="{{ $totalQuestions }}"></div>
                </div>
                <span class="badge bg-info text-dark mt-3">Gunakan NISN sama jika ingin memperbarui data</span>
              </div>
            </div>
            @error('jawaban')
              <p class="text-danger small mb-3">{{ $message }}</p>
            @enderror
            <div class="questionnaire-panel">
              @forelse($questions as $q)
                @php
                  $oldAnswer = old('jawaban.'.$q->id);
                  $questionError = $errors->has('jawaban.'.$q->id) || ($errors->has('jawaban') && ($oldAnswer === null || $oldAnswer === ''));
                @endphp
                <div class="question-card mb-3 {{ $questionError ? 'is-question-invalid' : '' }}" data-question-card>
                  <div class="d-flex gap-3 mb-3">
                    <span class="question-number">{{ $loop->iteration }}</span>
                    <div>
                      <p class="fw-semibold mb-1">{{ $q->pertanyaan }}</p>
                      <p class="text-muted small mb-0">Pilih satu jawaban yang paling sesuai.</p>
                    </div>
                  </div>
                  <div class="likert-options" role="radiogroup" aria-label="Jawaban untuk pertanyaan {{ $loop->iteration }}">
                    @foreach($answerLabels as $value => $label)
                      @php $inputId = 'jawaban_'.$q->id.'_'.$value; @endphp
                      <div class="position-relative">
                        <input
                          type="radio"
                          id="{{ $inputId }}"
                          name="jawaban[{{ $q->id }}]"
                          value="{{ $value }}"
                          class="likert-input {{ $questionError ? 'is-invalid' : '' }}"
                          {{ (string) $oldAnswer === (string) $value ? 'checked' : '' }}
                          required
                        >
                        <label class="likert-label" for="{{ $inputId }}">
                          <span class="likert-dot" aria-hidden="true"></span>
                          <span class="likert-value">{{ $value }}</span>
                          <span class="likert-text">{{ $label }}</span>
                        </label>
                      </div>
                    @endforeach
                  </div>
                  @error('jawaban.'.$q->id)
                    <div class="question-error text-danger small mt-2">{{ $message }}</div>
                  @else
                    <div class="question-error text-danger small mt-2">Pertanyaan ini wajib dijawab</div>
                  @enderror
                </div>
              @empty
                <div class="text-center text-muted py-4">Belum ada pertanyaan kuesioner.</div>
              @endforelse
            </div>
          </div>

          <div class="d-flex flex-column flex-sm-row gap-2">
            <button class="btn btn-primary">Kirim dan Lihat Rekomendasi</button>
            <a href="{{ route('home') }}" class="btn btn-outline-secondary">Batal</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    var form = document.querySelector('form.needs-validation');
    var cards = Array.prototype.slice.call(document.querySelectorAll('[data-question-card]'));
    var progressText = document.getElementById('questionnaireProgressText');
    var progressBar = document.getElementById('questionnaireProgressBar');
    var totalQuestions = cards.length;

    function getAnsweredCount() {
      return cards.filter(function (card) {
        return card.querySelector('.likert-input:checked');
      }).length;
    }

    function updateProgress() {
      var answered = getAnsweredCount();
      var percentage = totalQuestions > 0 ? Math.round((answered / totalQuestions) * 100) : 0;

      if (progressText) {
        progressText.textContent = answered + ' dari ' + totalQuestions + ' pertanyaan telah dijawab';
      }

      if (progressBar) {
        progressBar.style.width = percentage + '%';
        progressBar.setAttribute('aria-valuenow', answered);
      }
    }

    cards.forEach(function (card) {
      card.querySelectorAll('.likert-input').forEach(function (input) {
        input.addEventListener('change', function () {
          card.classList.remove('is-question-invalid');
          updateProgress();
        });
      });
    });

    if (form) {
      form.addEventListener('submit', function (event) {
        var firstInvalidCard = null;

        cards.forEach(function (card) {
          var hasAnswer = card.querySelector('.likert-input:checked');
          card.classList.toggle('is-question-invalid', !hasAnswer);

          if (!hasAnswer && !firstInvalidCard) {
            firstInvalidCard = card;
          }
        });

        updateProgress();

        if (firstInvalidCard) {
          event.preventDefault();
          event.stopPropagation();
          firstInvalidCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
      });
    }

    updateProgress();

    var invalidElement = document.querySelector('.is-question-invalid, .is-invalid');
    if (invalidElement) {
      invalidElement.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
  });
</script>
@endsection
