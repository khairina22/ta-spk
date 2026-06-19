<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Prodi;

class ProdiSeeder extends Seeder
{
    public function run()
    {
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS = 0');
        Prodi::truncate();
        Prodi::create(['nama_prodi'=>'Teknik Informatika']);
        Prodi::create(['nama_prodi'=>'Sistem Informasi']);
        Prodi::create(['nama_prodi'=>'Teknik Elektro']);
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS = 1');
    }
}
