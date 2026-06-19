@extends('layouts.admin')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-3 mb-4">
  <div>
    <h4 class="mb-1">Pertanyaan Kuesioner</h4>
    <p class="text-muted mb-0">Kelola pertanyaan kuesioner untuk klasifikasi prodi.</p>
  </div>
  <a href="{{ route('admin.kuesioner.create') }}" class="btn btn-primary btn-sm">Tambah Pertanyaan</a>
</div>
<div class="card shadow-sm">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover table-bordered align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th class="text-center" style="width: 70px;">#</th>
            <th>Pertanyaan</th>
            <th>Prodi</th>
            <th class="text-center" style="width: 180px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($pertanyaan as $p)
            <tr>
              <td class="text-center">{{ $p->id }}</td>
              <td>{{ $p->pertanyaan }}</td>
              <td>{{ $p->prodi->nama_prodi ?? '-' }}</td>
              <td class="text-center">
                <div class="table-actions">
                  <a href="{{ route('admin.kuesioner.edit', $p) }}" class="btn btn-sm btn-secondary">Edit</a>
                  <form method="POST" action="{{ route('admin.kuesioner.destroy', $p) }}" class="d-inline m-0" data-confirm="Yakin ingin menghapus pertanyaan ini?">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="text-center text-muted py-4">Belum ada pertanyaan kuesioner.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
<div class="d-flex justify-content-end mt-3">
  <div class="pagination-sm">
    {{ $pertanyaan->links() }}
  </div>
</div>
@endsection