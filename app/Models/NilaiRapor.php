<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NilaiRapor extends Model
{
    use HasFactory;

    protected $table = 'nilai_rapor';
    protected $guarded = [];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id', 'id');
    }

    public function average()
    {
        $s = 0;
        $count = 0;
        for ($i = 1; $i <= 5; $i++) {
            $field = 'semester_' . $i;
            if (isset($this->$field)) {
                $s += (float) $this->$field;
                $count++;
            }
        }
        return $count ? $s / $count : 0;
    }
}
