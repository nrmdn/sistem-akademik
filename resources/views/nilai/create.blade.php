@extends('layouts.main')
@section('title', 'Tambah Nilai Siswa')
@section('content')
<div class="card card-primary">
    <form action="{{ route('nilai.store') }}" method="POST">
        @csrf
        <div class="card-body">
            <div class="form-group">
                <label>Pilih Siswa</label>
                <select name="siswa_id" class="form-control">
                    <option value="1">Siswa A</option>
                </select>
            </div>
            <div class="form-group">
                <label>Mata Pelajaran</label>
                <input type="text" name="mata_pelajaran" class="form-control" required>
            </div>
            <div class="row">
                <div class="col-4"><label>Tugas</label><input type="number" name="nilai_tugas" class="form-control"></div>
                <div class="col-4"><label>UTS</label><input type="number" name="nilai_uts" class="form-control"></div>
                <div class="col-4"><label>UAS</label><input type="number" name="nilai_uas" class="form-control"></div>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Simpan Data</button>
        </div>
    </form>
</div>
@endsection
