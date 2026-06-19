@extends('layouts.admin')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-3 mb-4">
  <div>
    <h4 class="mb-1">Data Prodi</h4>
    <p class="text-muted mb-0">Kelola daftar prodi dan mata pelajaran pendukung.</p>
  </div>
  <a href="{{ route('admin.prodi.create') }}" class="btn btn-primary btn-sm">Tambah Prodi</a>
</div>
<div class="card shadow-sm">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover table-bordered align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th class="text-center" style="width: 70px;">#</th>
            <th>Nama Prodi</th>
            <th class="text-center" style="width: 180px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($prodis as $p)
            <tr>
              <td class="text-center">{{ $p->id }}</td>
              <td>{{ $p->nama_prodi }}</td>
              <td class="text-center">
                <a href="{{ route('admin.prodi.edit', $p) }}" class="btn btn-sm btn-secondary me-1">Edit</a>
                <form method="POST" action="{{ route('admin.prodi.destroy', $p) }}" class="d-inline" data-confirm="Yakin ingin menghapus prodi ini?">
                  @csrf @method('DELETE')
                  <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="3" class="text-center text-muted py-4">Belum ada data prodi.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
<div class="d-flex justify-content-end mt-3">
  {{ $prodis->links() }}
</div>
@endsection
