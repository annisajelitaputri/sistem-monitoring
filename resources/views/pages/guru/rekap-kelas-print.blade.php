<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rekap absensi siswa - {{ $kelas->nama_kelas ?? '-' }} - {{ $namaBulan }} {{ $tahun }}</title>
    <style>
        @page { size: A4 landscape; margin: 10mm; }
        body { font-family: Arial, sans-serif; font-size: 9px; color: #111; margin: 16px; }
        .no-print { margin-bottom: 12px; display: flex; gap: 8px; }
        .no-print button, .no-print a {
            padding: 7px 14px; font-size: 12px; border-radius: 6px; text-decoration: none;
            border: 1px solid #cbd5e1; background: #fff; color: #0f1b4d; cursor: pointer;
        }
        .no-print .primary { background: #1d3fc0; border-color: #1d3fc0; color: #fff; }
        h2 { margin: 0 0 6px; font-size: 15px; }
        .meta { margin-bottom: 10px; line-height: 1.5; font-size: 11px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #444; padding: 3px 2px; text-align: center; }
        td.nama { text-align: left; white-space: nowrap; padding-left: 5px; }
        .libur { background: #e5e7eb; color: #6b7280; }
        .note { margin-top: 8px; font-size: 10px; color: #555; }
        @media print {
            body { margin: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button type="button" class="primary" onclick="window.print()">Cetak / Simpan PDF</button>
        <a href="{{ route('guru.rekap-kelas.index', ['kelas_id' => $kelas->id ?? null, 'mapel_id' => $mapel->id ?? null, 'bulan' => $bulan, 'tahun' => $tahun]) }}">Kembali</a>
    </div>

    <h2>Rekap Absensi Siswa - SMKN 9 Luwu</h2>
    <div class="meta">
        Guru: {{ auth()->user()->name ?? '-' }} &nbsp;|&nbsp;
        Kelas: {{ $kelas->nama_kelas ?? '-' }} &nbsp;|&nbsp;
        Mapel: {{ $mapel->nama ?? '-' }}<br>
        Periode: {{ $namaBulan }} {{ $tahun }}
    </div>

    <table>
        <thead>
        <tr>
            <th>No</th>
            <th>NIS</th>
            <th>Nama</th>
            @foreach ($hari as $h)
                <th class="{{ $h['libur'] ? 'libur' : '' }}">{{ $h['tgl'] }}</th>
            @endforeach
            <th>H</th><th>S</th><th>I</th><th>A</th><th>Total</th><th>%</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($rows as $i => $r)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $r['nis'] }}</td>
                <td class="nama">{{ $r['nama'] }}</td>
                @foreach ($hari as $h)
                    <td class="{{ $h['libur'] ? 'libur' : '' }}">{{ $r['cells'][$h['tgl']] ?? '' }}</td>
                @endforeach
                <td>{{ $r['h'] }}</td>
                <td>{{ $r['s'] }}</td>
                <td>{{ $r['i'] }}</td>
                <td>{{ $r['a'] }}</td>
                <td>{{ $r['total'] }}</td>
                <td>{{ $r['persen'] }}%</td>
            </tr>
        @empty
            <tr>
                <td colspan="{{ count($hari) + 9 }}">Belum ada siswa aktif di kelas ini.</td>
            </tr>
        @endforelse
        </tbody>
    </table>

    <p class="note">Sel kosong = belum diabsen. Kolom abu-abu = Sabtu/Minggu. % hadir dihitung dari hari yang sudah diabsen.</p>

    <script>
        window.addEventListener('load', function () {
            window.print();
        });
    </script>
</body>
</html>
