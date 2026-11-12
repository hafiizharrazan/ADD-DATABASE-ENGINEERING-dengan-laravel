<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KrsDetail extends Model
{
    protected $fillable = ['krs_id', 'kelas_kuliah_id'];

    public function krs()
    {
        return $this->belongsTo(Krs::class);
    }

    public function kelasKuliah()
    {
        return $this->belongsTo(KelasKuliah::class);
    }
}