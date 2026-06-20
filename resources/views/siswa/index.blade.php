@extends('layouts.main')

@section('title', 'Data Siswa')

@section('styles')
  <link rel="stylesheet" href="{{ asset('adminlte/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
  <link rel="stylesheet" href="{{ asset('adminlte/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('content')
<div class="container-fluid">
<div class="card-header d-flex justify-content-between align-items-center">
    <h3 class="card-title">Daftar Siswa</h3>
    <div class="ml-auto">
        <a href="{{ route('siswa.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Tambah</a>

        <form action="{{ route('siswa.import') }}" method="POST" enctype="multipart/form-data" class="d-inline">
            @csrf
            <input type="file" name="file" onchange="this.form.submit()" style="display:none;" id="fileInput">
            <label for="fileInput" class="btn btn-success btn-sm mb-0">
                <i class="fas fa-upload"></i> Import Excel
            </label>
        </form>
    </div>
</div>
        </div>
        <div class="card-body">
            <table id="tabel-siswa" class="table table-bordered table-striped table-hover">
                <thead>
                    <tr>
                        <th style="width: 5%;">No</th>
                        <th>NISN</th>
                        <th>Nama Lengkap</th>
                        <th>Kelas</th>
                        <th style="width: 15%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($siswas as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->nisn }}</td>
                        <td>{{ $item->nama }}</td>
                        <td>{{ $item->kelas->nama_kelas ?? 'Belum ada kelas' }}</td>
                        <td>
                            <a href="#" class="btn btn-info btn-sm"><i class="fas fa-edit"></i> Edit</a>
                            <a href="#" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i> Hapus</a>
                        </td>
                        <td>
    <a href="{{ route('siswa.show', $item->id) }}" class="btn btn-info btn-sm">
        <i class="fas fa-eye"></i> Lihat Nilai
    </a>

    <a href="#" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
    <a href="#" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></a>
</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
  <script src="{{ asset('adminlte/plugins/datatables/jquery.dataTables.min.js') }}"></script>
  <script src="{{ asset('adminlte/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
  <script src="{{ asset('adminlte/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>

  <script>
    $(function () {
      $('#tabel-siswa').DataTable({
        "paging": true,
        "lengthChange": true,
        "searching": true,
        "ordering": true,
        "info": true,
        "autoWidth": false,
        "responsive": true,
      });
    });
  </script>
@endsection
