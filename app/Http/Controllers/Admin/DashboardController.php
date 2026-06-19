<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HasilRekomendasi;
use App\Models\Prodi;
use App\Models\Mapel;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSiswa = Siswa::count();
        $totalHasil = HasilRekomendasi::count();
        $totalProdi = Prodi::count();
        $totalMapel = Mapel::count();

        $topProdiData = HasilRekomendasi::select('prodi_id', DB::raw('COUNT(*) AS total'))
            ->groupBy('prodi_id')
            ->orderByDesc('total')
            ->first();

        $mostRecommendedProdi = null;
        if ($topProdiData) {
            $mostRecommendedProdi = Prodi::find($topProdiData->prodi_id);
        }

        $recommendedCounts = HasilRekomendasi::select('prodi_id', DB::raw('COUNT(*) AS total'))
            ->groupBy('prodi_id')
            ->orderByDesc('total')
            ->with('prodi')
            ->get();

        $prodis = Prodi::with('mapel')->orderBy('nama_prodi')->get();

        return view('admin.dashboard', compact(
            'totalSiswa',
            'totalHasil',
            'totalProdi',
            'totalMapel',
            'mostRecommendedProdi',
            'topProdiData',
            'recommendedCounts',
            'prodis'
        ));
    }
}
