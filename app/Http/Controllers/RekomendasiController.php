<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Preferensi;
use App\Models\HasilRekomendasi;
use App\Models\Prodi;
use App\Services\TopsisService;

class RekomendasiController extends Controller
{
    public function show($id, TopsisService $topsis)
    {
        $siswa = Siswa::with(['nilaiRapor','nilaiMapel','jawabanKuesioner'])->findOrFail($id);
        $prefs = Preferensi::pluck('bobot','kriteria')->toArray();

        // ensure order: Nilai Rapor, Mapel Pendukung, Kuesioner
        $weights = [
            $prefs['Nilai Rapor'] ?? 0.7,
            $prefs['Mapel Pendukung'] ?? 0.2,
            $prefs['Kuesioner'] ?? 0.1,
        ];

        $matrix = $topsis->buildDecisionMatrixForStudent($siswa);
        $calculation = $topsis->runWithDetails($matrix, $weights);
        $results = $calculation['results'];

        // save results (only final ranking values)
        HasilRekomendasi::where('siswa_id', $siswa->id)->delete();
        foreach ($results as $r){
            HasilRekomendasi::create([
                'siswa_id' => $siswa->id,
                'prodi_id' => $r['id_prodi'],
                'nilai_preferensi' => $r['nilai_preferensi'],
                'ranking' => $r['ranking'],
            ]);
        }

        $top3 = array_slice($results, 0, 3);
        $prodis = Prodi::whereIn('id', array_keys($matrix))->get()->keyBy('id');

        return view('public.result', compact('siswa','top3','results','weights','matrix','calculation','prodis'));
    }
}
