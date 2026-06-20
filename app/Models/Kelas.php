<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    protected $fillable = ['nama_kelas'];

    // Relasi: 1 Kelas memiliki banyak Siswa
    public function siswas()
    {
        return $this->hasMany(Siswa::class);
    }
}

