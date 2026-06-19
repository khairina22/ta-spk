<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Preferensi;
use App\Services\AhpService;

class PreferensiController extends Controller
{
    public function index()
    {
        $prefs = Preferensi::all();
        return view('admin.preferensi.index', compact('prefs'));
    }

    public function edit()
    {
        $prefs = Preferensi::all();
        $criteria = ['Nilai Rapor', 'Mapel Pendukung', 'Kuesioner'];
        return view('admin.preferensi.edit', compact('prefs', 'criteria'));
    }

    public function update(Request $request, AhpService $ahp) //
    {
        $request->validate([
            'matrix.0.1' => 'required|numeric|gt:0',
            'matrix.0.2' => 'required|numeric|gt:0',
            'matrix.1.2' => 'required|numeric|gt:0',
        ], [
            'matrix.0.1.required' => 'Perbandingan Nilai Rapor vs Mapel Pendukung harus diisi.',
            'matrix.0.2.required' => 'Perbandingan Nilai Rapor vs Kuesioner harus diisi.',
            'matrix.1.2.required' => 'Perbandingan Mapel Pendukung vs Kuesioner harus diisi.',
            'matrix.*.numeric' => 'Nilai perbandingan harus angka.',
            'matrix.*.gt' => 'Nilai perbandingan harus lebih besar dari 0.',
        ]);

        $matrix = [
            [1.0, (float)$request->input('matrix.0.1'), (float)$request->input('matrix.0.2')],
            [round(1 / max(0.000001, $request->input('matrix.0.1')), 6), 1.0, (float)$request->input('matrix.1.2')],
            [round(1 / max(0.000001, $request->input('matrix.0.2')), 6), round(1 / max(0.000001, $request->input('matrix.1.2')), 6), 1.0],
        ];

        $res = $ahp->computeWeights($matrix);
        $status = $res['cr'] <= 0.1 ? 'Konsisten' : 'Tidak Konsisten';

        if ($res['cr'] <= 0.1) {
            Preferensi::truncate();
            $criteria = ['Nilai Rapor', 'Mapel Pendukung', 'Kuesioner'];
            foreach ($criteria as $i => $k) {
                Preferensi::create(['kriteria' => $k, 'bobot' => $res['weights'][$i]]);
            }
            return redirect()->back()->withInput()->with('success', 'Preferensi AHP tersimpan')->with('ahp_result', $res)->with('ahp_status', $status);
        }

        return redirect()->back()->withInput()->withErrors(['matrix' => 'Perbandingan belum konsisten (CR > 0.1)'])->with('ahp_result', $res)->with('ahp_status', $status);
    }
}
