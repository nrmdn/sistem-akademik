<!DOCTYPE html>
<html>
<head>
    <title>Struk Nilai Siswa</title>
    <style>
        body { font-family: sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table, th, td { border: 1px solid black; padding: 8px; text-align: left; }
    </style>
</head>
<body>
    <h2 style="text-align: center;">E-RAPORT SMK AL-HABIBATAIN</h2>
    <hr>
    <p><strong>Nama Siswa:</strong> {{ $nilai->siswa->nama }}</p>
    <p><strong>NISN:</strong> {{ $nilai->siswa->nisn }}</p>
    <p><strong>Mata Pelajaran:</strong> {{ $nilai->mapel->nama_mapel }}</p>

    <table>
        <tr>
            <th>Nilai Tugas</th>
            <th>Nilai UTS</th>
            <th>Nilai UAS</th>
        </tr>
        <tr>
            <td>{{ $nilai->nilai_tugas }}</td>
            <td>{{ $nilai->nilai_uts }}</td>
            <td>{{ $nilai->nilai_uas }}</td>
        </tr>
    </table>

    <h3 style="margin-top: 20px;">Nilai Akhir: {{ number_format($nilai->total, 2) }}</h3>
    <h3>Status: {{ $nilai->status }}</h3>
</body>
</html>
