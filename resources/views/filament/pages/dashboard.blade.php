<x-filament::page>
    <x-filament::card>
        <h2 class="text-lg font-bold mb-2 text-gray-800 dark:text-gray-100">
            Download Laporan Pemilihan
        </h2>
        <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">
            Unduh laporan hasil pemilihan dalam format PDF.
        </p>
        <div class="flex flex-wrap gap-3">
            <x-filament::button tag="a" href="{{ route('laporan.export.pdf.bar') }}" color="primary"
                icon="heroicon-o-chart-bar" style="padding: 8px 16px;">
                Download PDF (Bar)
            </x-filament::button>
            <x-filament::button tag="a" href="{{ route('laporan.export.pdf.pie') }}" color="success"
                icon="heroicon-o-chart-pie" style="padding: 8px 16px;">
                Download PDF (Pie)
            </x-filament::button>
        </div>
    </x-filament::card>

    @php
        $totalSiswa = \App\Models\Siswa::count();
        $totalKandidat = \App\Models\Kandidat::count();
        $pemilihans = \App\Models\Pemilihan::all();

        $waktuBerakhirList = [];
        foreach ($pemilihans as $pemilihan) {
            if ($pemilihan->ditutup_pada) {
                $selisih = floor(now()->diffInDays($pemilihan->ditutup_pada, false));
                if ($selisih > 0) {
                    $warna = '#F59E0B';
                    $label = "{$selisih} Hari Lagi";
                } elseif ($selisih === 0) {
                    $warna = '#16A34A';
                    $label = 'Berakhir Hari Ini';
                } else {
                    $warna = '#6B7280';
                    $label = 'Telah Berakhir';
                }
                $waktuBerakhirList[] = "• <strong>{$pemilihan->nama}</strong>: <span style='color: {$warna}'>{$label}</span>";
            }
        }
        if (empty($waktuBerakhirList)) {
            $waktuBerakhirList[] = 'Belum ada data pemilihan.';
        }
    @endphp

    <x-filament::card class="mt-6">
        <h2 class="text-lg font-bold mb-5 text-gray-800 dark:text-gray-100">Statistik Umum Pemilihan</h2>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-4">

            <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-4">
                <h3 class="font-semibold text-gray-700 dark:text-gray-200">Total Siswa</h3>
                <p class="text-2xl font-bold text-indigo-600 dark:text-indigo-400">{{ $totalSiswa }}</p>
                <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Jumlah seluruh siswa terdaftar.</p>
            </div>

            <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-4">
                <h3 class="font-semibold text-gray-700 dark:text-gray-200">Total Kandidat</h3>
                <p class="text-2xl font-bold text-green-600 dark:text-green-400">{{ $totalKandidat }}</p>
                <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                    Jumlah seluruh kandidat dari semua pemilihan.
                </p>
            </div>

            <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-4">
                <h3 class="font-semibold text-gray-700 dark:text-gray-200">Waktu Berakhir Pemilihan</h3>
                <p class="text-2xl font-bold text-amber-600 dark:text-amber-400">⏳</p>
                <p class="text-sm text-gray-700 dark:text-gray-200 mt-1 font-bold">
                    {!! implode('<br>', $waktuBerakhirList) !!}
                </p>
            </div>
        </div>
    </x-filament::card>


    @once
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @endonce

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-8">
        @foreach ($pemilihans as $pemilihan)
            @php
                $kandidats = $pemilihan->kandidat()->withCount('votes')->get();
                $labels = $kandidats->pluck('nama')->toArray();
                $data = $kandidats->pluck('votes_count')->toArray();
                $totalSiswa = \App\Models\Siswa::count();
                $golput = max($totalSiswa - $pemilihan->votes()->distinct('siswa_id')->count(), 0);
                $labels[] = 'Golput';
                $data[] = $golput;
                $baseColors = ['#3B82F6', '#22C55E', '#F59E0B', '#EF4444', '#8B5CF6', '#EC4899', '#14B8A6'];
                $chartId = 'chart-pie-' . $pemilihan->id;
                $barChartId = 'chart-bar-' . $pemilihan->id;
                $totalVotes = array_sum($data) ?: 1;
                $selisih = $pemilihan->ditutup_pada ? floor(now()->diffInDays($pemilihan->ditutup_pada, false)) : null;
                if ($selisih > 0) {
                    $status = "<span style='color:#f59e0b;'><br>{$selisih} Hari Lagi</span><br>";
                } elseif ($selisih === 0) {
                    $status = "<span style='color:#16a34a;'>Berakhir Hari Ini</span>";
                } else {
                    $status = "<span style='color:#6b7280;'>Telah Berakhir</span>";
                }
            @endphp

            <x-filament::card>
                <h2 class="text-center font-semibold text-gray-800 dark:text-gray-100">{{ $pemilihan->nama }}</h2>
                <br>
                <div class="text-center text-sm mb-4">
                    <p class="text-gray-500 dark:text-gray-300">
                        <strong>{{ $kandidats->count() }} Kandidat |
                            {!! $status !!}</strong>
                    </p>
                </div>
                <div class="flex justify-center mt-4">
                    <div style="width: 180px; height: 180px;">
                        <canvas id="{{ $chartId }}"></canvas>
                    </div>
                </div>
                <table style="margin-top: 40px; margin-bottom: 40px;"
                    class="w-full text-sm border-t border-gray-400 dark:border-gray-600 mt-6">
                    <thead>
                        <tr class="text-left text-gray-600 dark:text-gray-200">
                            <th class="py-2">Kandidat</th>
                            <th class="py-2 text-right">Jumlah Suara</th>
                            <th class="py-2 text-right">Persentase</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($labels as $index => $label)
                            @php
                                $percent = round(($data[$index] / $totalVotes) * 100, 1);
                                $isGolput = $index === count($labels) - 1;
                                $color = $isGolput ? '#9CA3AF' : $baseColors[$index % count($baseColors)];
                            @endphp
                            <tr class="border-t border-gray-500 dark:border-gray-700">
                                <td class="py-1 flex items-center gap-2 text-gray-700 dark:text-gray-200 font-medium">
                                    <span class="inline-block w-3 h-3 rounded-full"
                                        style="background-color: {{ $color }}"></span>
                                    {{ $label }}
                                </td>
                                <td class="py-1 text-right text-gray-700 dark:text-gray-200 font-medium">
                                    {{ $data[$index] }}</td>
                                <td class="py-1 text-right text-gray-700 dark:text-gray-200 font-medium">
                                    {{ $percent }}%</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-6">
                    <canvas id="{{ $barChartId }}" style="height: 200px;"></canvas>
                </div>
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const ctxPie = document.getElementById('{{ $chartId }}');
                        const ctxBar = document.getElementById('{{ $barChartId }}');
                        if (!ctxPie || !ctxBar) return;
                        const colors = @json($baseColors);
                        const totalLabels = @json($labels);
                        const totalData = @json($data);
                        const grayColor = window.matchMedia('(prefers-color-scheme: dark)').matches ? '#6B7280' : '#9CA3AF';
                        const finalColors = [...colors.slice(0, totalLabels.length - 1), grayColor];
                        new Chart(ctxPie, {
                            type: 'pie',
                            data: {
                                labels: totalLabels,
                                datasets: [{
                                    data: totalData,
                                    backgroundColor: finalColors,
                                    borderWidth: 2,
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    legend: {
                                        display: false
                                    },
                                    tooltip: {
                                        callbacks: {
                                            label: function(context) {
                                                const label = context.label || '';
                                                const value = context.parsed || 0;
                                                const total = context.chart._metasets[0].total;
                                                const percent = ((value / total) * 100).toFixed(1);
                                                return `${label}: ${percent}% (${value} suara)`;
                                            }
                                        }
                                    }
                                }
                            }
                        });
                        new Chart(ctxBar, {
                            type: 'bar',
                            data: {
                                labels: totalLabels,
                                datasets: [{
                                    data: totalData,
                                    backgroundColor: finalColors,
                                    borderWidth: 1,
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                scales: {
                                    y: {
                                        beginAtZero: true,
                                        ticks: {
                                            color: '#6b7280'
                                        }
                                    },
                                    x: {
                                        ticks: {
                                            color: '#6b7280'
                                        }
                                    }
                                },
                                plugins: {
                                    legend: {
                                        display: false
                                    }
                                }
                            }
                        });
                    });
                </script>
            </x-filament::card>
        @endforeach
    </div>
</x-filament::page>
