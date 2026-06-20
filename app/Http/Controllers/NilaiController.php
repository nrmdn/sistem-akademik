<?php
namespace App\Http\Controllers;

use App\Models\Nilai;
use Illuminate\Http\Request;
use App\Exports\NilaiExport;
use App\Imports\NilaiImport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class NilaiController extends Controller
{
    public function index()
    {
        // POIN 3: Joint Table (Mengambil data Nilai beserta data Siswa yang berelasi)
        $nilais = Nilai::with('siswa')->get();

        // Variabel awal untuk simulasi logika SUM
        $total_semua_nilai_akhir = 0;

        foreach ($nilais as $item) {
            // POIN 8: Logika Aritmatika (+, *)
            // Menghitung bobot nilai (Tugas 30%, UTS 30%, UAS 40%)
            $bobot_tugas = $item->nilai_tugas * 0.3;
            $bobot_uts = $item->nilai_uts * 0.3;
            $bobot_uas = $item->nilai_uas * 0.4;

            // Menjumlahkan untuk dapat nilai akhir
            $item->nilai_akhir = $bobot_tugas + $bobot_uts + $bobot_uas;

            // POIN 8: Logika Kondisional (IF, IF AND, IF OR)
            // Menentukan status kelulusan berdasarkan kriteria
            if ($item->nilai_akhir >= 75 && $item->nilai_uas >= 70) {
                // IF AND: Nilai akhir minimal 75 DAN nilai UAS minimal 70
                $item->status = "Lulus";
            } elseif ($item->nilai_akhir >= 60 || $item->nilai_tugas >= 90) {
                // IF OR: Nilai akhir minimal 60 ATAU nilai tugasnya sangat tinggi (90)
                $item->status = "Remedial";
            } else {
                // Kondisi dasar jika tidak memenuhi syarat di atas
                $item->status = "Tidak Lulus";
            }

            // Logika SUM (Menjumlahkan semua nilai akhir untuk mencari total keseluruhan kelas)
            $total_semua_nilai_akhir += $item->nilai_akhir;
        }

        // POIN 8: Logika Pembagian (/)
        $jumlah_siswa = $nilais->count();
        // Mencegah error pembagian dengan nol jika data masih kosong
        $rata_rata_kelas = $jumlah_siswa > 0 ? ($total_semua_nilai_akhir / $jumlah_siswa) : 0;

        // Mengirim data hasil hitungan ke View (yang akan kita buat di Tahap 4)
        return view('nilai.index', compact('nilais', 'rata_rata_kelas'));

    }
// Fungsi untuk Export
    public function exportExcel()
    {
        return Excel::download(new NilaiExport, 'Data_Nilai_Siswa.xlsx');
    }

    // Fungsi untuk Import
    public function importExcel(Request $request)
    {
        // Validasi file harus excel
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv'
        ]);

        Excel::import(new NilaiImport, $request->file('file'));

        // Kembali ke halaman nilai dengan pesan sukses
        return redirect()->route('nilai.index')->with('success', 'Data Nilai berhasil di-import dari Excel!');
    }

    // POIN 6: Fungsi Export PDF Keseluruhan
    public function exportPdf()
    {
        $nilais = Nilai::with('siswa')->get();

        // Kita jalankan perhitungan ulang agar PDF mendapatkan data yang akurat
        foreach ($nilais as $item) {
            $item->nilai_akhir = ($item->nilai_tugas * 0.3) + ($item->nilai_uts * 0.3) + ($item->nilai_uas * 0.4);

            if ($item->nilai_akhir >= 75 && $item->nilai_uas >= 70) {
                $item->status = "Lulus";
            } elseif ($item->nilai_akhir >= 60 || $item->nilai_tugas >= 90) {
                $item->status = "Remedial";
            } else {
                $item->status = "Tidak Lulus";
            }
        }

        // loadView akan mengubah file blade menjadi PDF
        $pdf = Pdf::loadView('nilai.pdf_semua', compact('nilais'));
        return $pdf->download('Laporan_Semua_Nilai.pdf'); // Langsung unduh
    }

    // POIN 7: Fungsi Cetak Struk/E-Raport Individu
    public function cetakStruk($id)
    {
        $nilai = Nilai::with('siswa')->findOrFail($id);

        $nilai->nilai_akhir = ($nilai->nilai_tugas * 0.3) + ($nilai->nilai_uts * 0.3) + ($nilai->nilai_uas * 0.4);

        if ($nilai->nilai_akhir >= 75 && $nilai->nilai_uas >= 70) {
            $nilai->status = "Lulus";
        } elseif ($nilai->nilai_akhir >= 60 || $nilai->nilai_tugas >= 90) {
            $nilai->status = "Remedial";
        } else {
            $nilai->status = "Tidak Lulus";
        }

        $pdf = Pdf::loadView('nilai.pdf_individu', compact('nilai'));
        // stream() digunakan agar PDF terbuka di tab browser baru (Preview), tidak langsung terunduh
        return $pdf->stream('Struk_Nilai_' . ($nilai->siswa->nama ?? 'Siswa') . '.pdf');
    }

}
