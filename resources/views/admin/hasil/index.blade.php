@extends('layouts.admin')

@push('styles')
<style>
  .ranking-cell {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    min-width: 160px;
  }

  .rank-mini {
    width: 2rem;
    height: 2rem;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 999px;
    color: #4F46E5;
    background: #eef2ff;
    font-size: 0.78rem;
    font-weight: 800;
    flex: 0 0 auto;
  }

  @media (max-width: 767.98px) {
    .ranking-cell {
      min-width: 190px;
    }
  }
</style>
@endpush

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-3 mb-4">
  <div>
    <h4 class="mb-1">Hasil Rekomendasi</h4>
    <p class="text-muted mb-0">Menampilkan tiga rekomendasi teratas per siswa dengan kontrol penghapusan data.</p>
  </div>
  <div class="d-flex flex-wrap gap-2">
    <form action="{{ route('admin.hasil.destroy.week') }}" method="POST" data-confirm="Yakin ingin menghapus data minggu ini?">
      @csrf
      @method('DELETE')
      <button type="submit" class="btn btn-outline-warning btn-sm"><i data-lucide="calendar-days" width="16" height="16"></i>Hapus Minggu Ini</button>
    </form>
    <form action="{{ route('admin.hasil.destroy.month') }}" method="POST" data-confirm="Yakin ingin menghapus data bulan ini?">
      @csrf
      @method('DELETE')
      <button type="submit" class="btn btn-outline-warning btn-sm"><i data-lucide="calendar-range" width="16" height="16"></i>Hapus Bulan Ini</button>
    </form>
    <form action="{{ route('admin.hasil.destroy.year') }}" method="POST" data-confirm="Yakin ingin menghapus data tahun ini?">
      @csrf
      @method('DELETE')
      <button type="submit" class="btn btn-outline-warning btn-sm"><i data-lucide="calendar-clock" width="16" height="16"></i>Hapus Tahun Ini</button>
    </form>
    <form action="{{ route('admin.hasil.destroy.all') }}" method="POST" data-confirm="Yakin ingin menghapus semua data hasil rekomendasi?">
      @csrf
      @method('DELETE')
      <button type="submit" class="btn btn-outline-danger btn-sm"><i data-lucide="trash-2" width="16" height="16"></i>Hapus Semua</button>
    </form>
  </div>
</div>

<div class="card shadow-sm mb-4">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover table-bordered align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th>Nama Siswa</th>
            <th>NISN/NIS</th>
            <th>Ranking 1</th>
            <th>Ranking 2</th>
            <th>Ranking 3</th>
            <th>Tanggal Input</th>
            <th class="text-center">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($hasil as $studentResults)
            @php
              $firstResult = $studentResults->first();
              $siswa = $firstResult?->siswa;
              $rankings = $studentResults->keyBy('ranking');
              $latestDate = $studentResults->max('created_at');
            @endphp
            <tr>
              <td>
                <div class="fw-semibold">{{ $siswa->nama ?? '-' }}</div>
              </td>
              <td>{{ $siswa->nisn ?? '-' }}</td>
              @for($rank = 1; $rank <= 3; $rank++)
                @php $item = $rankings->get($rank); @endphp
                <td>
                  @if($item)
                    <div class="ranking-cell">
                      <span class="rank-mini">#{{ $rank }}</span>
                      <div>
                        <div class="fw-semibold">{{ $item->prodi->nama_prodi ?? '-' }}</div>
                        <div class="text-muted small">Nilai: {{ number_format($item->nilai_preferensi, 4) }}</div>
                      </div>
                    </div>
                  @else
                    <span class="text-muted">-</span>
                  @endif
                </td>
              @endfor
              <td>{{ $latestDate ? $latestDate->format('d-m-Y H:i') : '-' }}</td>
              <td class="text-center">
                @if($siswa)
                  <form action="{{ route('admin.hasil.destroy', $siswa) }}" method="POST" data-confirm="Yakin ingin menghapus seluruh hasil rekomendasi siswa ini?">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger"><i data-lucide="trash-2" width="15" height="15"></i>Hapus</button>
                  </form>
                @else
                  <span class="text-muted">-</span>
                @endif
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="text-center text-muted py-4">Tidak ada hasil rekomendasi.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

<div class="d-flex justify-content-end">
  {{ $hasil->links() }}
</div>
@endsection
