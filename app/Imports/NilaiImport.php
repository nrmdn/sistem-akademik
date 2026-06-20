<?php
namespace App\Imports;

use App\Models\Nilai;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class NilaiImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        return new Nilai([
            // Nama indeks array di bawah ini HARUS SAMA dengan judul header di file Excel kamu
            'siswa_id'       => $row['siswa_id'],
            'mata_pelajaran' => $row['mata_pelajaran'],
            'nilai_tugas'    => $row['tugas'],
            'nilai_uts'      => $row['uts'],
            'nilai_uas'      => $row['uas'],
        ]);
    }
}
