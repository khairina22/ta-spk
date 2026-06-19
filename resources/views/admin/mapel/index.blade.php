@extends('layouts.admin')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
  <div>
    <h4 class="mb-1">Data Mapel</h4>
    <p class="text-muted mb-0">Kelola daftar mata pelajaran yang digunakan untuk perhitungan rekomendasi.</p>
  </div>
  <a href="{{ route('admin.mapel.create') }}" class="btn btn-primary btn-sm">Tambah Mapel</a>
</div>
<div class="card shadow-sm">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover table-bordered align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th class="text-center" style="width: 70px;">#</th>
            <th>Nama Mapel</th>
            <th class="text-center" style="width: 200px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($mapels as $m)
            <tr>
              <td class="text-center">{{ $m->id }}</td>
              <td>{{ $m->nama_mapel }}</td>
              <td class="text-center">
                <div class="table-actions">
                  <a href="{{ route('admin.mapel.edit', $m) }}" class="btn btn-sm btn-secondary">Edit</a>
                  <form method="POST" action="{{ route('admin.mapel.destroy', $m) }}" class="d-inline m-0" data-confirm="Yakin ingin menghapus mapel ini?">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="3" class="text-center text-muted py-4">Belum ada data mapel.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
<div class="d-flex justify-content-end mt-3">
  <div class="pagination-sm">
    {{ $mapels->links() }}
  </div>
</div>
@endsection
