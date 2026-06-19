<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mapel extends Model
{
    use HasFactory;

    protected $table = 'mapel';
    protected $guarded = [];

    public function prodi()
    {
        return $this->belongsToMany(Prodi::class, 'prodi_mapel', 'mapel_id', 'prodi_id');
    }

    public function nilai()
    {
        return $this->hasMany(NilaiMapel::class, 'mapel_id', 'id');
    }
}
