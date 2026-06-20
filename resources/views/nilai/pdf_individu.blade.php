<!DOCTYPE html>
<html>
<head>
    <title>Struk Nilai Individu</title>
    <style>
        body { font-family: sans-serif; font-size: 14px; }
        .header { text-align: center; border-bottom: 2px solid black; padding-bottom: 10px; margin-bottom: 20px; }
        .info-table { width: 100%; margin-bottom: 20px; }
        .info-table td { padding: 5px 0; }
        .nilai-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .nilai-table th, .nilai-table td { border: 1px solid black; padding: 10px; text-align: center; }
        .nilai-table th { background-color: #e0e0e0; }
        .footer { text-align: right; margin-top: 40px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>E-RAPORT & STRUK NILAI</h2>
        <p>SMK AL-HABIBATAIN</p>
    </div>

    <table class="info-table">
        <tr>
            <td width="20%"><strong>Nama Siswa</strong></td>
            <td width="5%">:</td>
            <td width="75%">{{ $nilai->siswa->nama ?? '-' }}</td>
        </tr>
        <tr>
            <td><strong>NIS</strong></td>
            <td>:</td>
            <td>{{ $nilai->siswa->nis ?? '-' }}</td>
        </tr>
        <tr>
            <td><strong>Mata Pelajaran</strong></td>
            <td>:</td>
            <td>{{ $nilai->mata_pelajaran }}</td>
        </tr>
    </table>

    <table class="nilai-table">
        <tr>
            <th>Nilai Tugas (30%)</th>
            <th>Nilai UTS (30%)</th>
            <th>Nilai UAS (40%)</th>
        </tr>
        <tr>
            <td>{{ $nilai->nilai_tugas }}</td>
            <td>{{ $nilai->nilai_uts }}</td>
            <td>{{ $nilai->nilai_uas }}</td>
        </tr>
    </table>

    <h3>Nilai Akhir : {{ number_format($nilai->nilai_akhir, 2) }}</h3>
    <h3>Status &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: <span style="text-transform: uppercase;">{{ $nilai->status }}</span></h3>

    <div class="footer">
        <p>Semarang, {{ date('d F Y') }}</p>
        <br><br><br>
        <p><strong>Wali Kelas / Guru Pengampu</strong></p>
    </div>
</body>
</html>
