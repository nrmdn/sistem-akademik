<!DOCTYPE html>
<html>
<head>
    <title>Laporan Data Nilai</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid black; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; text-align: center; }
        h2 { text-align: center; margin-bottom: 5px; }
        .text-center { text-align: center; }
    </style>
</head>
<body>
    <h2>LAPORAN AKADEMIK KESELURUHAN</h2>
    <p class="text-center">SMK AL-HABIBATAIN</p>
    <hr>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Siswa</th>
                <th>Mata Pelajaran</th>
                <th>Tugas</th>
                <th>UTS</th>
                <th>UAS</th>
                <th>Nilai Akhir</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($nilais as $index => $item)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $item->siswa->nama ?? '-' }}</td>
                <td>{{ $item->mata_pelajaran }}</td>
                <td class="text-center">{{ $item->nilai_tugas }}</td>
                <td class="text-center">{{ $item->nilai_uts }}</td>
                <td class="text-center">{{ $item->nilai_uas }}</td>
                <td class="text-center"><strong>{{ number_format($item->nilai_akhir, 2) }}</strong></td>
                <td class="text-center">{{ $item->status }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
