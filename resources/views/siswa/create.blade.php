@extends('layouts.main')
@section('title', 'Tambah Siswa Baru')

@section('content')
<div class="card card-primary">
    <form action="{{ route('siswa.store') }}" method="POST">
        @csrf
        <div class="card-body">
            <div class="form-group">
    <label>NISN</label>
    <input type="text" name="nisn" class="form-control" placeholder="Masukkan NISN" required>
</div>
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" placeholder="Masukkan Nama" required>
            </div>
            <div class="form-group">
                <label>Kelas</label>
                <select name="kelas_id" class="form-control" required>
                    <option value="">-- Pilih Kelas --</option>
                    @foreach($kelas as $k)
                        <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Simpan Data</button>
            <a href="{{ route('siswa.index') }}" class="btn btn-default">Batal</a>
        </div>
    </form>
</div>
@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
@endsection
