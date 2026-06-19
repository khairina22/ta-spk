<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // add nisn column if missing
        if (!Schema::hasColumn('siswa', 'nisn')) {
            Schema::table('siswa', function (Blueprint $table) {
                $table->string('nisn')->nullable()->after('nama');
            });
            // try to add unique index; ignore if it fails
            try {
                Schema::table('siswa', function (Blueprint $table) {
                    $table->unique('nisn');
                });
            } catch (\Exception $e) {
                // ignore index creation errors to keep migration safe on messy DBs
            }
        }

        // add unique on nilai_rapor.siswa_id
        try {
            Schema::table('nilai_rapor', function (Blueprint $table) {
                $table->unique('siswa_id');
            });
        } catch (\Exception $e) {
            // ignore
        }

        // add composite unique on nilai_mapel(siswa_id,mapel_id)
        try {
            Schema::table('nilai_mapel', function (Blueprint $table) {
                $table->unique(['siswa_id', 'mapel_id']);
            });
        } catch (\Exception $e) {
            // ignore
        }

        // add composite unique on jawaban_kuesioner(siswa_id,pertanyaan_id)
        try {
            Schema::table('jawaban_kuesioner', function (Blueprint $table) {
                $table->unique(['siswa_id', 'pertanyaan_id']);
            });
        } catch (\Exception $e) {
            // ignore
        }
    }

    public function down()
    {
        // drop indexes if present (use Laravel default names)
        try {
            Schema::table('jawaban_kuesioner', function (Blueprint $table) {
                $table->dropUnique('jawaban_kuesioner_siswa_id_pertanyaan_id_unique');
            });
        } catch (\Exception $e) {
            // ignore
        }

        try {
            Schema::table('nilai_mapel', function (Blueprint $table) {
                $table->dropUnique('nilai_mapel_siswa_id_mapel_id_unique');
            });
        } catch (\Exception $e) {
        }

        try {
            Schema::table('nilai_rapor', function (Blueprint $table) {
                $table->dropUnique('nilai_rapor_siswa_id_unique');
            });
        } catch (\Exception $e) {
        }

        try {
            Schema::table('siswa', function (Blueprint $table) {
                $table->dropUnique('siswa_nisn_unique');
                $table->dropColumn('nisn');
            });
        } catch (\Exception $e) {
        }
    }
};
