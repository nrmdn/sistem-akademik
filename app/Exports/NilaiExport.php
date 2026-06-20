<?php

namespace App\Exports;

use App\Models\Nilai;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class NilaiExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        // Mengambil data nilai beserta data siswa yang berelasi
        return Nilai::with('siswa')->get();
    }

    public function map($nilai): array
    {
        // Menyusun baris data di Excel
        return [
            $nilai->siswa->nis ?? 'Tidak ada',
            $nilai->siswa->nama ?? 'Tidak ada',
            $nilai->mata_pelajaran,
            $nilai->nilai_tugas,
            $nilai->nilai_uts,
            $nilai->nilai_uas,
        ];
    }

    public function headings(): array
    {
        // Judul kolom di baris pertama Excel
        return [
            'NIS',
            'Nama Siswa',
            'Mata Pelajaran',
            'Nilai Tugas',
            'Nilai UTS',
            'Nilai UAS',
        ];
    }
}
