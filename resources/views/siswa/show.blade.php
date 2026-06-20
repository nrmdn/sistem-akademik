@extends('layouts.main')
@section('title', 'Detail Nilai Siswa')

@section('content')
<div class="card">
    <div class="card-header">
        <h5>Data Siswa: {{ $siswa->nama }} ({{ $siswa->nisn }})</h5>
        <a href="{{ route('nilai.create', ['siswa_id' => $siswa->id]) }}" class="btn btn-primary btn-sm">
            + Tambah Nilai
        </a>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Mapel</th>
                    <th>Tugas</th>
                    <th>UTS</th>
                    <th>UAS</th>
                </tr>
            </thead>
            <tbody>
                @foreach($siswa->nilais as $nilai)
                <tr>
                    <td>{{ $nilai->mapel->nama_mapel }}</td>
                    <td>{{ $nilai->nilai_tugas }}</td>
                    <td>{{ $nilai->nilai_uts }}</td>
                    <td>{{ $nilai->nilai_uas }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
