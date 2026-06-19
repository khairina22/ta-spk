<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prodi extends Model
{
    use HasFactory;

    protected $table = 'prodi';
    protected $guarded = [];

    public function mapel()
    {
        return $this->belongsToMany(Mapel::class, 'prodi_mapel', 'prodi_id', 'mapel_id');
    }

    public function pertanyaan()
    {
        return $this->hasMany(PertanyaanKuesioner::class, 'prodi_id', 'id');
    }

    public function hasilRekomendasi()
    {
        return $this->hasMany(HasilRekomendasi::class, 'prodi_id', 'id');
    }
}
