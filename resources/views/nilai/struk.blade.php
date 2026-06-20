<h2>Struk Nilai Individu</h2>
<p>Nama: {{ $nilai->siswa->nama }}</p>
<p>Mapel: {{ $nilai->mata_pelajaran }}</p>
<p>Nilai Akhir: {{ number_format($nilai->nilai_akhir, 2) }}</p>
