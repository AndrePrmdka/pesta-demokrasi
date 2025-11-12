<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Kandidat;
use App\Models\Pemilihan;
use App\Models\Pengaturan;
use App\Models\Vote;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Http;

class LaporanController extends Controller
{
    private function generateChartImage($labels, $data, $type = 'bar')
    {
        $baseColors = [
            '#3B82F6', // biru
            '#10B981', // hijau
            '#F59E0B', // oranye
            '#EF4444', // merah
            '#8B5CF6', // ungu
            '#F472B6', // pink
        ];

        $golputColor = '#9CA3AF';

        $colors = array_slice($baseColors, 0, count($labels) - 1);

        $colors[] = $golputColor;

        $chartConfig = [
            'type' => $type,
            'data' => [
                'labels' => $labels,
                'datasets' => [[
                    'label' => 'Perolehan Suara',
                    'data' => $data,
                    'backgroundColor' => $colors,
                    'borderColor' => '#fff',
                    'borderWidth' => 1,
                ]],
            ],
            'options' => [
                'plugins' => [
                    'title' => [
                        'display' => true,
                        'text' => $type === 'pie'
                            ? 'Grafik Pie Suara Kandidat + Golput'
                            : 'Grafik Batang Suara Kandidat + Golput',
                        'font' => ['size' => 16],
                    ],
                    'legend' => [
                        'position' => 'bottom',
                        'labels' => [
                            'font' => ['size' => 12],
                        ],
                    ],
                ],
            ],
        ];

        $response = Http::get('https://quickchart.io/chart', [
            'c' => json_encode($chartConfig),
            'width' => 600,
            'height' => 300,
            'format' => 'png',
        ]);

        return base64_encode($response->body());
    }

    private function getLaporanData($chartType)
    {
        $sekolah = Pengaturan::first();
        $laporanData = [];

        foreach (Pemilihan::with('kandidat')->get() as $pemilihan) {
            $totalSiswa = Siswa::count();
            $sudahVote = Vote::where('pemilihan_id', $pemilihan->id)
                ->distinct('siswa_id')
                ->count('siswa_id');

            $golput = max(0, $totalSiswa - $sudahVote);
            $partisipasi = $totalSiswa > 0 ? round(($sudahVote / $totalSiswa) * 100, 2) : 0;

            $rekap = $pemilihan->kandidat->map(function ($k) {
                return [
                    'nama' => $k->nama,
                    'kelas' => $k->kelas,
                    'votes' => $k->votes()->count(),
                ];
            });

            $labels = $rekap->pluck('nama')->toArray();
            $data = $rekap->pluck('votes')->toArray();

            $labels[] = 'Golput';
            $data[] = $golput;

            $chartImage = $this->generateChartImage($labels, $data, $chartType);

            $rekap->push([
                'nama' => 'Golput',
                'kelas' => '-',
                'votes' => $golput,
            ]);

            $hari = $pemilihan->ditutup_pada
                ? floor(now()->diffInDays($pemilihan->ditutup_pada, false))
                : null;

            if ($hari === null) {
                $waktuTersisa = '-';
            } elseif ($hari > 0) {
                $waktuTersisa = "{$hari} hari lagi";
            } elseif ($hari === 0) {
                $waktuTersisa = 'Berakhir hari ini';
            } else {
                $waktuTersisa = 'Telah berakhir';
            }

            $laporanData[] = [
                'pemilihan' => $pemilihan,
                'periode' => $pemilihan->periode,
                'rekap' => $rekap,
                'chartImage' => $chartImage,
                'waktuTersisa' => $waktuTersisa,
                'sudahVote' => $sudahVote,
                'golput' => $golput,
                'partisipasi' => $partisipasi,
            ];
        }

        return compact('laporanData', 'sekolah', 'chartType');
    }

    public function exportPdfBar()
    {
        $data = $this->getLaporanData('bar');
        $pdf = Pdf::loadView('laporan.pdf', $data);
        return $pdf->download('laporan_pemilihan_bar_' . now()->format('Y-m-d_H-i-s') . '.pdf');
    }

    public function exportPdfPie()
    {
        $data = $this->getLaporanData('pie');
        $pdf = Pdf::loadView('laporan.pdf', $data);
        return $pdf->download('laporan_pemilihan_pie_' . now()->format('Y-m-d_H-i-s') . '.pdf');
    }
}
