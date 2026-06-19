<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mapel;

class MapelSeeder extends Seeder
{
    public function run()
    {
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS = 0');
        Mapel::truncate();
        Mapel::create(['nama_mapel'=>'Matematika']);
        Mapel::create(['nama_mapel'=>'Fisika']);
        Mapel::create(['nama_mapel'=>'Kimia']);
        Mapel::create(['nama_mapel'=>'Bahasa Inggris']);
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS = 1');
    }
}
