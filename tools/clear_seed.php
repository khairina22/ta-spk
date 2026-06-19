<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

echo "Clearing seeded data...\n";
DB::statement('SET FOREIGN_KEY_CHECKS = 0');
$tables = ['hasil_rekomendasi','preferensi','jawaban_kuesioner','pertanyaan_kuesioner','nilai_mapel','nilai_rapor','prodi_mapel','prodi','mapel','siswa'];
foreach ($tables as $t) {
    if (Schema::hasTable($t)) {
        DB::table($t)->truncate();
        echo "Truncated: $t\n";
    }
}
DB::statement('SET FOREIGN_KEY_CHECKS = 1');
echo "Done.\n";
