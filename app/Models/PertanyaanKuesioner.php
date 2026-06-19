<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PertanyaanKuesioner extends Model
{
    use HasFactory;

    protected $table = 'pertanyaan_kuesioner';
    protected $guarded = [];

    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'prodi_id', 'id');
    }

    public function jawaban()
    {
        return $this->hasMany(JawabanKuesioner::class, 'pertanyaan_id', 'id');
    }
}
