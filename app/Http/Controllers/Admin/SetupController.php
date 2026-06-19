<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SetupController extends Controller
{
    public function index()
    {
        return view('admin.setup.index');
    }

    public function clearSeededData()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS = 0');
        $tables = ['hasil_rekomendasi','preferensi','jawaban_kuesioner','pertanyaan_kuesioner','nilai_mapel','nilai_rapor','prodi_mapel','prodi','mapel','siswa'];
        foreach ($tables as $t) {
            DB::table($t)->truncate();
        }
        DB::statement('SET FOREIGN_KEY_CHECKS = 1');
        return redirect()->route('admin.dashboard')->with('success','Data seeded dihapus. Silakan input data baru.');
    }
}
