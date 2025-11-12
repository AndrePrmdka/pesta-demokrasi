<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Hasil Pemilihan</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #222;
            margin: 25px;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 8px;
            margin-bottom: 15px;
        }

        .header h2 {
            margin: 0;
            font-size: 18px;
            text-transform: uppercase;
        }

        .header p {
            margin: 2px 0;
            font-size: 11px;
        }

        .judul-laporan {
            text-align: center;
            margin: 15px 0;
        }

        .judul-laporan h3 {
            margin: 0;
            font-size: 15px;
            text-transform: uppercase;
        }

        .stats {
            margin-bottom: 15px;
        }

        .stats table {
            width: 100%;
            border-collapse: collapse;
        }

        .stats td {
            border: 1px solid #ddd;
            padding: 6px;
            vertical-align: middle;
        }

        .section-title {
            font-weight: bold;
            font-size: 13px;
            margin-top: 20px;
            margin-bottom: 8px;
            color: #111;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }

        table.data th,
        table.data td {
            border: 1px solid #ccc;
            padding: 6px;
            text-align: center;
        }

        table.data th {
            background-color: #f3f3f3;
            font-weight: bold;
        }

        table.data tbody tr:nth-child(even) {
            background-color: #fafafa;
        }

        table.data tr.golput-row {
            background-color: #E5E7EB;
            font-weight: bold;
            color: #374151;
        }

        .chart {
            text-align: center;
            margin: 15px 0;
        }

        .footer {
            text-align: right;
            font-size: 10px;
            color: #777;
            margin-top: 25px;
        }

        .page-break {
            page-break-after: always;
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>{{ $sekolah->nama_sekolah ?? 'Nama Sekolah' }}</h2>
        <p>{{ $sekolah->alamat ?? '-' }}</p>
        <p>Email: {{ $sekolah->email ?? '-' }}</p>
    </div>

    <div class="judul-laporan">
        <h3>LAPORAN HASIL PEMILIHAN</h3>
        <p>Disusun otomatis oleh sistem E-Voting</p>
    </div>

    @foreach ($laporanData as $data)
        <div class="judul-laporan">
            <h3>{{ $data['pemilihan']->nama }}</h3>
            <p>Periode: {{ $data['periode'] ?? '-' }}</p>
        </div>

        <div class="stats">
            <table>
                <tr>
                    <td><b>Dibuka Pada</b></td>
                    <td>{{ $data['pemilihan']->dibuka_pada?->format('d F Y H:i') ?? '-' }}</td>
                    <td><b>Ditutup Pada</b></td>
                    <td>{{ $data['pemilihan']->ditutup_pada?->format('d F Y H:i') ?? '-' }}</td>
                </tr>
                <tr>
                    <td><b>Waktu Tersisa</b></td>
                    <td colspan="3">{{ $data['waktuTersisa'] }}</td>
                </tr>
                <tr>
                    <td><b>Sudah Vote</b></td>
                    <td>{{ $data['sudahVote'] }}</td>
                    <td><b>Belum Vote (Golput)</b></td>
                    <td>{{ $data['golput'] }}</td>
                </tr>
                <tr>
                    <td><b>Partisipasi</b></td>
                    <td colspan="3">{{ $data['partisipasi'] }}%</td>
                </tr>
            </table>
        </div>

        <div class="section-title">
            Visualisasi Perolehan Suara Kandidat + Golput ({{ strtoupper($chartType) }} Chart)
        </div>

        <div class="chart">
            @if (!empty($data['chartImage']))
                <img src="data:image/png;base64,{{ $data['chartImage'] }}" width="480">
            @else
                <p><i>Grafik tidak tersedia</i></p>
            @endif
        </div>

        <div class="section-title">Rekapitulasi Hasil Kandidat</div>
        <table class="data">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kandidat</th>
                    <th>Kelas</th>
                    <th>Perolehan Suara</th>
                    <th>Persentase</th>
                </tr>
            </thead>
            <tbody>
                @php $total = $data['rekap']->sum('votes'); @endphp
                @foreach ($data['rekap'] as $i => $kandidat)
                    @php $persen = $total > 0 ? round(($kandidat['votes'] / $total) * 100, 2) : 0; @endphp
                    <tr @if ($kandidat['nama'] === 'Golput') class="golput-row" @endif>
                        <td>{{ $i + 1 }}</td>
                        <td style="text-align: left;">{{ $kandidat['nama'] }}</td>
                        <td>{{ $kandidat['kelas'] }}</td>
                        <td>{{ $kandidat['votes'] }}</td>
                        <td><b>{{ $persen }}%</b></td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        @if (!$loop->last)
            <div class="page-break"></div>
        @endif
    @endforeach

    <div class="footer">
        Dicetak pada: {{ now()->format('d F Y, H:i') }}
    </div>

</body>

</html>
