<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $fillable = ['nisn', 'nama', 'kelas_id'];

    // Relasi: Siswa dimiliki oleh 1 Kelas
    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }
}
