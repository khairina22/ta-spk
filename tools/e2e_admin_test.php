<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Mapel;
use App\Models\Prodi;
use App\Models\PertanyaanKuesioner;
use App\Models\Preferensi;
use App\Models\Siswa;
use App\Services\TopsisService;
use Illuminate\Support\Facades\DB;

echo "E2E admin test: Creating sample mapel, prodi, linking, questions, setting preferensi...\n";

// create mapel/prodi/etc. Disable FK checks because migrations used non-standard PK names
DB::statement('SET FOREIGN_KEY_CHECKS = 0');
Mapel::truncate();
Prodi::truncate();
PertanyaanKuesioner::truncate();
Preferensi::truncate();
Siswa::truncate();

$m1 = Mapel::create(['nama_mapel'=>'Matematika']);
$m2 = Mapel::create(['nama_mapel'=>'Fisika']);
$m3 = Mapel::create(['nama_mapel'=>'Bahasa Inggris']);

$p1 = Prodi::create(['nama_prodi'=>'Teknik Informatika']);
$p2 = Prodi::create(['nama_prodi'=>'Sistem Informasi']);

$p1->mapel()->sync([$m1->id,$m3->id]);
$p2->mapel()->sync([$m2->id,$m3->id]);

PertanyaanKuesioner::create(['prodi_id'=>$p1->id,'pertanyaan'=>'Saya suka pemrograman']);
PertanyaanKuesioner::create(['prodi_id'=>$p2->id,'pertanyaan'=>'Saya suka analisis data']);

// set preferensi
Preferensi::create(['kriteria'=>'Nilai Rapor','bobot'=>0.7]);
Preferensi::create(['kriteria'=>'Mapel Pendukung','bobot'=>0.2]);
Preferensi::create(['kriteria'=>'Kuesioner','bobot'=>0.1]);

DB::statement('SET FOREIGN_KEY_CHECKS = 1');

echo "Created sample data.\n";

$s = Siswa::create(['nama'=>'Test Siswa','asal_sekolah'=>'SMA X','asal_jurusan'=>'IPA']);

// insert nilai and jawaban while FK checks off
DB::statement('SET FOREIGN_KEY_CHECKS = 0');
DB::table('nilai_rapor')->insert(['siswa_id'=>$s->id,'semester_1'=>85,'semester_2'=>86,'semester_3'=>87,'semester_4'=>88,'semester_5'=>89]);
// nilai mapel (semester 3..5)
DB::table('nilai_mapel')->insert(['siswa_id'=>$s->id,'mapel_id'=>$m1->id,'semester_3'=>90,'semester_4'=>88,'semester_5'=>85]);
DB::table('nilai_mapel')->insert(['siswa_id'=>$s->id,'mapel_id'=>$m3->id,'semester_3'=>80,'semester_4'=>82,'semester_5'=>null]);
// jawaban kuesioner
 $q1 = PertanyaanKuesioner::where('prodi_id',$p1->id)->first();
DB::table('jawaban_kuesioner')->insert(['siswa_id'=>$s->id,'pertanyaan_id'=>$q1->id,'nilai_jawaban'=>5]);

DB::statement('SET FOREIGN_KEY_CHECKS = 1');

echo "Running TOPSIS for sample siswa...\n";
$topsis = new TopsisService();
$matrix = $topsis->buildDecisionMatrixForStudent($s);
$weights = Preferensi::pluck('bobot','kriteria')->toArray();
$w = [$weights['Nilai Rapor'] ?? 0.7, $weights['Mapel Pendukung'] ?? 0.2, $weights['Kuesioner'] ?? 0.1];
$results = $topsis->run($matrix, $w);

echo "TOPSIS Results:\n";
foreach ($results as $r) {
    $prodi = Prodi::find($r['id_prodi']);
    echo "- {$prodi->nama_prodi}: " . number_format($r['nilai_preferensi'],4) . " (rank {$r['ranking']})\n";
}

echo "E2E admin test completed.\n";
