<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Krs extends Model
{
    protected $table = 'krs';

    protected $fillable = ['mahasiswa_id', 'tahun_akademik', 'semester', 'status', 'diajukan_at'];

    protected function casts(): array
    {
        return ['diajukan_at' => 'datetime'];
    }

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class);
    }

    public function details()
    {
        return $this->hasMany(KrsDetail::class);
    }
}