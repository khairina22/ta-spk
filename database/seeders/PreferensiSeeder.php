<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Preferensi;

class PreferensiSeeder extends Seeder
{
    public function run()
    {
        Preferensi::truncate();
        Preferensi::create(['kriteria'=>'Nilai Rapor','bobot'=>0.70]);
        Preferensi::create(['kriteria'=>'Mapel Pendukung','bobot'=>0.20]);
        Preferensi::create(['kriteria'=>'Kuesioner','bobot'=>0.10]);
    }
}
