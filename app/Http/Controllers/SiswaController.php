<?php
namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;
use App\Models\Kelas;
use App\Imports\SiswaImport;
use Maatwebsite\Excel\Facades\Excel;

class SiswaController extends Controller
{
    public function index()
    {
        // POIN 3: Joint Table menggunakan Eloquent ORM 'with'
        // Ini akan mengambil semua data siswa beserta data kelas yang berelasi
        $siswas = Siswa::with('kelas')->get();

        return view('siswa.index', compact('siswas'));
    }
public function create()
{
    // Mengambil data kelas untuk pilihan di dropdown
    $kelas = Kelas::all();
    return view('siswa.create', compact('kelas'));
}

public function store(Request $request)
{
    $validated = $request->validate([
        'nisn' => 'required|unique:siswas,nisn',
        'nama' => 'required',
        'kelas_id' => 'required'
    ]);

    \App\Models\Siswa::create($request->all());

    return redirect()->route('siswa.index')->with('success', 'Data berhasil disimpan!');
}

public function importExcel(Request $request)
{
    $request->validate(['file' => 'required|mimes:xlsx,xls']);
    Excel::import(new SiswaImport, $request->file('file'));
    return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil di-import!');
}

public function show($id)
{
    // Mengambil data siswa dan relasi ke tabel nilai (serta mapelnya)
    $siswa = \App\Models\Siswa::with('nilais.mapel')->findOrFail($id);
    return view('siswa.show', compact('siswa'));
}
}
