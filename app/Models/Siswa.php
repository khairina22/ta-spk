<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use HasFactory;

    protected $table = 'siswa';
    protected $guarded = [];

    public function nilaiRapor()
    {
        return $this->hasOne(NilaiRapor::class, 'siswa_id', 'id');
    }

    public function nilaiMapel()
    {
        return $this->hasMany(NilaiMapel::class, 'siswa_id', 'id');
    }

    public function jawabanKuesioner()
    {
        return $this->hasMany(JawabanKuesioner::class, 'siswa_id', 'id');
    }

    public function hasilRekomendasi()
    {
        return $this->hasMany(HasilRekomendasi::class, 'siswa_id', 'id');
    }
}
