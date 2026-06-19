<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\StoreSiswaRequest;
use App\Models\Siswa;
use App\Models\NilaiRapor;
use App\Models\NilaiMapel;
use App\Models\JawabanKuesioner;
use App\Models\PertanyaanKuesioner;
use App\Models\Prodi;
use App\Models\Mapel;

class SiswaController extends Controller
{
    public function home()
    {
        $summary = [
            'siswa' => Siswa::count(),
            'prodi' => Prodi::count(),
            'mapel' => Mapel::count(),
            'pertanyaan' => PertanyaanKuesioner::count(),
        ];

        return view('public.home', compact('summary'));
    }

    public function create()
    {
        return view('public.form');
    }

    public function store(StoreSiswaRequest $request)
    {
        $data = $request->validated();

        // create or update siswa based on nisn
        $siswa = Siswa::updateOrCreate(
            ['nisn' => $data['nisn']],
            [
                'nama' => $data['nama'],
                'asal_sekolah' => $data['asal_sekolah'] ?? null,
                'asal_jurusan' => $data['asal_jurusan'] ?? null,
            ]
        );

        // nilai rapor
        NilaiRapor::updateOrCreate(
            ['siswa_id' => $siswa->id],
            [
                'semester_1' => $data['semester_1'] ?? null,
                'semester_2' => $data['semester_2'] ?? null,
                'semester_3' => $data['semester_3'] ?? null,
                'semester_4' => $data['semester_4'] ?? null,
                'semester_5' => $data['semester_5'] ?? null,
            ]
        );

        // nilai mapel per semester (semester 3..5)
        $mapelInput = $request->input('mapel', []); // expected mapel[{id}][3|4|5]
        foreach ($mapelInput as $id_mapel => $vals) {
            $sem3 = isset($vals[3]) && $vals[3] !== '' ? $vals[3] : null;
            $sem4 = isset($vals[4]) && $vals[4] !== '' ? $vals[4] : null;
            $sem5 = isset($vals[5]) && $vals[5] !== '' ? $vals[5] : null;
            NilaiMapel::updateOrCreate(
                ['siswa_id' => $siswa->id, 'mapel_id' => $id_mapel],
                ['semester_3' => $sem3, 'semester_4' => $sem4, 'semester_5' => $sem5]
            );
        }

        // kuesioner answers as jawaban.{id_pertanyaan} => value
        $questions = PertanyaanKuesioner::with('prodi')->get()->keyBy('id');
        foreach ($data['jawaban'] as $id_q => $val) {
            if (!isset($questions[$id_q])) {
                continue;
            }
            $question = $questions[$id_q];
            JawabanKuesioner::updateOrCreate(
                ['siswa_id' => $siswa->id, 'pertanyaan_id' => $id_q],
                ['prodi_id' => $question->prodi_id, 'nilai_jawaban' => $val]
            );
        }

        return redirect()->route('rekomendasi.show', $siswa->id);
    }
}
