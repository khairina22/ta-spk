@extends('layouts.admin')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-3 mb-4">
  <div>
    <h4 class="mb-1">Preferensi AHP</h4>
    <p class="text-muted mb-0">Kelola bobot kriteria dan matriks perbandingan AHP.</p>
  </div>
  <a href="{{ route('admin.preferensi.edit') }}" class="btn btn-primary btn-sm">Edit Preferensi</a>
</div>
<div class="card shadow-sm">
  <div class="card-body">
    <p class="mb-3">Bobot saat ini:</p>
    <div class="table-responsive">
      <table class="table table-bordered table-sm align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th>Kriteria</th>
            <th class="text-end">Bobot</th>
          </tr>
        </thead>
        <tbody>
          @forelse(App\Models\Preferensi::all() as $p)
            <tr>
              <td>{{ $p->kriteria }}</td>
              <td class="text-end">{{ number_format($p->bobot, 4) }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="2" class="text-center text-muted py-4">Belum ada preferensi yang disimpan.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
