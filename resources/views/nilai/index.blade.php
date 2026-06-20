@extends('layouts.main')

@section('title', 'Data Nilai Siswa')

@section('styles')
  <link rel="stylesheet" href="{{ asset('adminlte/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
  <link rel="stylesheet" href="{{ asset('adminlte/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('content')
<div class="container-fluid">
    <div class="alert alert-info">
        <h5><i class="icon fas fa-chart-line"></i> Info Statistik Kelas</h5>
        Rata-rata Nilai Kelas Keseluruhan: <strong>{{ number_format($rata_rata_kelas, 2) }}</strong>
    </div>

    <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title">Daftar Nilai Akademik</h3>
            <div class="ml-auto">
                <a href="{{ route('nilai.export') }}" class="btn btn-success btn-sm">
                    <i class="fas fa-file-excel"></i> Export Excel
                </a>
                <a href="{{ route('nilai.export.pdf') }}" class="btn btn-danger btn-sm">
                    <i class="fas fa-file-pdf"></i> Export PDF
                </a>
                <button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#modalImport">
                    <i class="fas fa-upload"></i> Import Excel
                </button>
            </div>
        </div>
        <div class="card-body">
            <table id="tabel-nilai" class="table table-bordered table-striped table-hover">
    <thead>
        <tr>
            <th style="width: 5%;">No</th>
            <th>Nama Siswa</th>
            <th>Mata Pelajaran</th>
            <th style="width: 10%;">Tugas</th>
            <th style="width: 10%;">UTS</th>
            <th style="width: 10%;">UAS</th>
            <th style="width: 12%;">Nilai Akhir</th>
            <th style="width: 12%;">Status</th>
            <th>Aksi</th> </tr>
    </thead>
    <tbody>
        @foreach($nilais as $index => $item)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $item->siswa->nama ?? 'Data Siswa Terhapus' }}</td>
            <td>{{ $item->mata_pelajaran }}</td>
            <td>{{ $item->nilai_tugas }}</td>
            <td>{{ $item->nilai_uts }}</td>
            <td>{{ $item->nilai_uas }}</td>
            <td><strong>{{ number_format($item->nilai_akhir, 2) }}</strong></td>
            <td>
                @if($item->status == 'Lulus')
                    <span class="badge badge-success">{{ $item->status }}</span>
                @elseif($item->status == 'Remedial')
                    <span class="badge badge-warning">{{ $item->status }}</span>
                @else
                    <span class="badge badge-danger">{{ $item->status }}</span>
                @endif
            </td>

            <td>
                <a href="{{ route('nilai.cetak', $item->id) }}" target="_blank" class="btn btn-secondary btn-sm">
                    <i class="fas fa-print"></i> Cetak
                </a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
        </div>
    </div>
</div>
<div class="modal fade" id="modalImport" tabindex="-1" role="dialog" aria-labelledby="modalImportLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalImportLabel">Import Data Nilai</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="{{ route('nilai.import') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="modal-body">
            <div class="form-group">
                <label>Pilih File Excel (.xlsx)</label>
                <input type="file" name="file" class="form-control" required>
                <small class="text-muted">Format header baris ke-1 wajib: <b>siswa_id, mata_pelajaran, tugas, uts, uas</b>.</small>
            </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Upload & Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@section('scripts')
  <script src="{{ asset('adminlte/plugins/datatables/jquery.dataTables.min.js') }}"></script>
  <script src="{{ asset('adminlte/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
  <script src="{{ asset('adminlte/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>

  <script>
    // Mengaktifkan fitur DataTables
    $(function () {
      $('#tabel-nilai').DataTable({
        "paging": true,          // Mengaktifkan halaman angka (1, 2, 3...)
        "lengthChange": true,    // Mengaktifkan pilihan jumlah data per halaman
        "searching": true,       // Mengaktifkan kolom pencarian
        "ordering": true,        // Mengaktifkan fitur klik judul kolom untuk mengurutkan
        "info": true,            // Menampilkan info "Showing 1 to 10 of x entries"
        "autoWidth": false,
        "responsive": true,
      });
    });
  </script>
@endsection
