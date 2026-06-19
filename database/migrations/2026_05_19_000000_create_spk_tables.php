<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('username')->unique();
                $table->string('password');
                $table->timestamps();
            });
        } else {
            if (!Schema::hasColumn('users','username')) {
                Schema::table('users', function (Blueprint $table) {
                    $table->string('username')->unique()->after('name');
                });
            }
        }

        Schema::create('siswa', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('nisn')->nullable()->unique();
            $table->string('asal_sekolah')->nullable();
            $table->string('asal_jurusan')->nullable();
            $table->timestamps();
        });

        Schema::create('prodi', function (Blueprint $table) {
            $table->id();
            $table->string('nama_prodi');
            $table->timestamps();
        });

        Schema::create('mapel', function (Blueprint $table) {
            $table->id();
            $table->string('nama_mapel');
            $table->timestamps();
        });

        Schema::create('prodi_mapel', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('prodi_id');
            $table->unsignedBigInteger('mapel_id');
            $table->foreign('prodi_id')->references('id')->on('prodi')->onDelete('cascade');
            $table->foreign('mapel_id')->references('id')->on('mapel')->onDelete('cascade');
            $table->timestamps();
        });

        Schema::create('nilai_rapor', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('siswa_id');
            $table->foreign('siswa_id')->references('id')->on('siswa')->onDelete('cascade');
            $table->unique('siswa_id');
            $table->decimal('semester_1',5,2)->nullable();
            $table->decimal('semester_2',5,2)->nullable();
            $table->decimal('semester_3',5,2)->nullable();
            $table->decimal('semester_4',5,2)->nullable();
            $table->decimal('semester_5',5,2)->nullable();
            $table->timestamps();
        });

        Schema::create('nilai_mapel', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('siswa_id');
            $table->unsignedBigInteger('mapel_id');
            $table->foreign('siswa_id')->references('id')->on('siswa')->onDelete('cascade');
            $table->foreign('mapel_id')->references('id')->on('mapel')->onDelete('cascade');
            $table->unique(['siswa_id','mapel_id']);
            // store per-semester values for semester 3..5 (nullable)
            $table->decimal('semester_3',5,2)->nullable();
            $table->decimal('semester_4',5,2)->nullable();
            $table->decimal('semester_5',5,2)->nullable();
            $table->timestamps();
        });

        Schema::create('pertanyaan_kuesioner', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('prodi_id');
            $table->foreign('prodi_id')->references('id')->on('prodi')->onDelete('cascade');
            $table->text('pertanyaan');
            $table->timestamps();
        });

        Schema::create('jawaban_kuesioner', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('siswa_id');
            $table->unsignedBigInteger('pertanyaan_id');
            $table->unsignedBigInteger('prodi_id');
            $table->foreign('siswa_id')->references('id')->on('siswa')->onDelete('cascade');
            $table->foreign('pertanyaan_id')->references('id')->on('pertanyaan_kuesioner')->onDelete('cascade');
            $table->foreign('prodi_id')->references('id')->on('prodi')->onDelete('cascade');
            $table->unique(['siswa_id','pertanyaan_id']);
            $table->tinyInteger('nilai_jawaban')->default(0);
            $table->timestamps();
        });

        Schema::create('preferensi', function (Blueprint $table) {
            $table->id();
            $table->string('kriteria');
            $table->decimal('bobot',5,4);
            $table->timestamps();
        });

        Schema::create('hasil_rekomendasi', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('siswa_id');
            $table->unsignedBigInteger('prodi_id');
            $table->foreign('siswa_id')->references('id')->on('siswa')->onDelete('cascade');
            $table->foreign('prodi_id')->references('id')->on('prodi')->onDelete('cascade');
            $table->decimal('nilai_preferensi',8,6);
            $table->integer('ranking');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('hasil_rekomendasi');
        Schema::dropIfExists('preferensi');
        Schema::dropIfExists('jawaban_kuesioner');
        Schema::dropIfExists('pertanyaan_kuesioner');
        Schema::dropIfExists('nilai_mapel');
        Schema::dropIfExists('nilai_rapor');
        Schema::dropIfExists('prodi_mapel');
        Schema::dropIfExists('mapel');
        Schema::dropIfExists('prodi');
        Schema::dropIfExists('siswa');
        Schema::dropIfExists('users');
    }
};
