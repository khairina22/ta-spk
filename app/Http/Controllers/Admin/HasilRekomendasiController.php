<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HasilRekomendasi;
use App\Models\Siswa;
use Carbon\Carbon;

class HasilRekomendasiController extends Controller
{
    public function index()
    {
        $hasil = HasilRekomendasi::select('siswa_id')
            ->selectRaw('MAX(created_at) as latest_created_at')
            ->where('ranking', '<=', 3)
            ->groupBy('siswa_id')
            ->orderByDesc('latest_created_at')
            ->paginate(50);

        $groupedResults = HasilRekomendasi::with('siswa','prodi')
            ->whereIn('siswa_id', $hasil->getCollection()->pluck('siswa_id'))
            ->where('ranking', '<=', 3)
            ->orderBy('ranking')
            ->get()
            ->groupBy('siswa_id');

        $hasil->setCollection(
            $hasil->getCollection()->map(function ($row) use ($groupedResults) {
                return $groupedResults->get($row->siswa_id, collect());
            })
        );

        return view('admin.hasil.index', compact('hasil'));
    }

    public function destroy(Siswa $siswa)
    {
        HasilRekomendasi::where('siswa_id', $siswa->id)->delete();

        return redirect()->route('admin.hasil.index')
            ->with('success', 'Seluruh hasil rekomendasi siswa berhasil dihapus.');
    }

    public function destroyWeek()
    {
        $start = Carbon::now()->startOfWeek();
        $end = Carbon::now()->endOfWeek();

        HasilRekomendasi::whereBetween('created_at', [$start, $end])->delete();

        return redirect()->route('admin.hasil.index')
            ->with('success', 'Data hasil rekomendasi minggu ini berhasil dihapus.');
    }

    public function destroyMonth()
    {
        $now = Carbon::now();

        HasilRekomendasi::whereMonth('created_at', $now->month)
            ->whereYear('created_at', $now->year)
            ->delete();

        return redirect()->route('admin.hasil.index')
            ->with('success', 'Data hasil rekomendasi bulan ini berhasil dihapus.');
    }

    public function destroyYear()
    {
        $now = Carbon::now();

        HasilRekomendasi::whereYear('created_at', $now->year)
            ->delete();

        return redirect()->route('admin.hasil.index')
            ->with('success', 'Data hasil rekomendasi tahun ini berhasil dihapus.');
    }

    public function destroyAll()
    {
        HasilRekomendasi::query()->delete();

        return redirect()->route('admin.hasil.index')
            ->with('success', 'Semua data hasil rekomendasi berhasil dihapus.');
    }
}
