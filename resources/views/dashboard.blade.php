<x-app-layout>

    <x-slot name="header">
        <h2 class="fw-bold">
            Dashboard Perpustakaan
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">

        {{-- Statistics Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6 mb-6">

            @foreach([
                ['Total Buku', $stats['total_buku'], 'bi-book', 'primary'],
                ['Anggota Aktif', $stats['total_anggota'], 'bi-people', 'success'],
                ['Sedang Dipinjam', $stats['sedang_dipinjam'], 'bi-journal-arrow-up', 'info'],
                ['Terlambat', $stats['terlambat'], 'bi-exclamation-triangle', 'danger'],
                ['Transaksi Hari Ini', $stats['transaksi_hari_ini'], 'bi-calendar-check', 'warning'],
                ['Buku Tersedia', $stats['buku_tersedia'], 'bi-bookshelf', 'secondary'],
                ['Total Transaksi', $stats['total_transaksi'], 'bi-receipt', 'dark'],
                ['Denda Bulan Ini', 'Rp ' . number_format($stats['denda_bulan_ini'], 0, ',', '.'), 'bi-cash', 'success'],
            ] as [$label, $value, $icon, $color])

                <div>
                    <div class="bg-white rounded-xl shadow border border-gray-200 h-full">
                        <div class="p-6 flex items-center">

                            <i class="bi {{ $icon }} text-4xl text-{{ $color }} mr-4"></i>

                            <div>
                                <p class="text-sm text-gray-500">{{ $label }}</p>
                                <p class="text-2xl font-bold text-gray-900">{{ $value }}</p>
                            </div>

                        </div>
                    </div>
                </div>

            @endforeach

        </div>

        {{-- Charts --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">

            <div class="lg:col-span-2">

                <div class="bg-white rounded-xl shadow border border-gray-200">

                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800">
                            Transaksi 6 Bulan Terakhir
                        </h3>
                    </div>

                    <div class="p-6">

                        <canvas id="chartTransaksi" height="100"></canvas>

                    </div>

                </div>

            </div>

            <div>

                <div class="bg-white rounded-xl shadow border border-gray-200 h-full">

                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800">
                            Top 5 Buku Populer
                        </h3>
                    </div>

                    <div class="p-6">

                        <canvas id="chartBuku" height="220"></canvas>

                    </div>

                </div>

            </div>

        </div>

        {{-- Dashboard Charts Advanced --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-6">

            {{-- Pie Chart: Kategori Buku --}}
            <div class="lg:col-span-3">
                <div class="bg-white rounded-xl shadow border border-gray-200 h-full">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <strong><i class="bi bi-pie-chart me-1"></i> Buku per Kategori</strong>
                    </div>
                    <div class="p-6">
                        <canvas id="chartKategori" height="220"></canvas>
                    </div>
                </div>
            </div>

            {{-- Bar Chart: Top 10 Buku Terpopuler --}}
            <div class="lg:col-span-5">
                <div class="bg-white rounded-xl shadow border border-gray-200 h-full">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <strong><i class="bi bi-bar-chart me-1"></i> Top 10 Buku Terpopuler</strong>
                    </div>
                    <div class="p-6">
                        <canvas id="chartTop10Buku" height="220"></canvas>
                    </div>
                </div>
            </div>

            {{-- Donut Chart: Status Transaksi --}}
            <div class="lg:col-span-4">
                <div class="bg-white rounded-xl shadow border border-gray-200 h-full">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <strong><i class="bi bi-circle-half me-1"></i> Status Transaksi</strong>
                    </div>
                    <div class="p-6">
                        <canvas id="chartStatusTransaksi" height="220"></canvas>
                    </div>
                </div>
            </div>

        </div>

        {{-- Line Chart: Trend Peminjaman 12 Bulan --}}
        <div class="bg-white rounded-xl shadow border border-gray-200 mb-6">
            <div class="px-6 py-4 border-b border-gray-200">
                <strong><i class="bi bi-graph-up me-1"></i> Trend Peminjaman 12 Bulan Terakhir</strong>
            </div>
            <div class="p-6">
                <canvas id="chartTrendPeminjaman" height="80"></canvas>
            </div>
        </div>

        {{-- Top 5 Anggota --}}
        <div class="bg-white rounded-xl shadow border border-gray-200 overflow-hidden mb-6">

            <div class="px-6 py-4 border-b border-gray-200">
                <strong>Top 5 Anggota Aktif</strong>
            </div>

            <div class="overflow-x-auto">

                <table class="min-w-full divide-y divide-gray-200">

                    <thead>

                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Nama
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Total Peminjaman
                            </th>
                        </tr>

                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse($anggotaAktif as $anggota)

                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                    {{$anggota->nama }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                    {{ $anggota->transaksis_count }}
                                </td>
                            </tr>

                        @empty

                            <tr>

                                <td colspan="2" class="text-center">
                                    Belum ada data
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        {{-- Recent Transactions --}}
        <div class="bg-white rounded-xl shadow border border-gray-200 overflow-hidden">

            <div class="px-6 py-4 border-b border-gray-200">
                <strong>Transaksi Terbaru</strong>
            </div>

            <div class="overflow-x-auto">

                <table class="min-w-full divide-y divide-gray-200">

                    <thead>

                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Kode
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Anggota
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Buku
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Tanggal Pinjam
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Status
                            </th>
                        </tr>

                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($recentTransaksi as $trx)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                    {{ $trx->kode_transaksi }}
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                    {{ $trx->anggota->nama }}
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                    {{ $trx->buku->judul }}
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                    {{ $trx->tanggal_pinjam->format('d/m/Y') }}
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($trx->status == 'Dipinjam')
                                        <span class="inline-flex items-center rounded-full bg-yellow-100 px-3 py-1 text-xs font-medium text-yellow-800">
                                            Dipinjam
                                        </span>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-800">
                                            Dikembalikan
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                                    Belum ada transaksi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>

            </div>

        </div>

    </div>

    @push('scripts')

        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

        <script>

            new Chart(document.getElementById('chartTransaksi'), {

                type: 'line',

                data: {

                    labels: @json($chartData->pluck('bulan')),

                    datasets: [

                        {
                            label: 'Peminjaman',
                            data: @json($chartData->pluck('pinjam')),
                            borderColor: '#0d6efd',
                            backgroundColor: 'transparent',
                            tension: 0.3
                        },

                        {
                            label: 'Pengembalian',
                            data: @json($chartData->pluck('kembali')),
                            borderColor: '#198754',
                            backgroundColor: 'transparent',
                            tension: 0.3
                        }

                    ]

                },

                options: {

                    responsive: true,

                    plugins: {

                        legend: {

                            position: 'top'

                        }

                    }

                }

            });

            new Chart(document.getElementById('chartBuku'), {

                type: 'pie',

                data: {

                    labels: @json($bukuPopuler->pluck('judul')),

                    datasets: [{

                        data: @json($bukuPopuler->pluck('transaksis_count')),

                        backgroundColor: [
                            '#0d6efd',
                            '#198754',
                            '#ffc107',
                            '#dc3545',
                            '#6f42c1'
                        ]

                    }]

                },

                options: {

                    responsive: true,

                    plugins: {

                        legend: {

                            position: 'bottom'

                        }

                    }

                }

            });

            // ==========================================================
            // DASHBOARD CHARTS ADVANCED
            // ==========================================================

            // Pie Chart: Kategori Buku
            new Chart(document.getElementById('chartKategori'), {
                type: 'pie',
                data: {
                    labels: @json($kategoriChart->pluck('label')),
                    datasets: [{
                        data: @json($kategoriChart->pluck('total')),
                        backgroundColor: @json($kategoriChart->pluck('warna')),
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });

            // Bar Chart: Top 10 Buku Terpopuler
            new Chart(document.getElementById('chartTop10Buku'), {
                type: 'bar',
                data: {
                    labels: @json($bukuPopuler->pluck('judul')),
                    datasets: [{
                        label: 'Jumlah Dipinjam',
                        data: @json($bukuPopuler->pluck('total')),
                        backgroundColor: '#0d6efd'
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        x: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            }
                        }
                    }
                }
            });

            // Donut Chart: Status Transaksi
            new Chart(document.getElementById('chartStatusTransaksi'), {
                type: 'doughnut',
                data: {
                    labels: ['Dipinjam', 'Dikembalikan', 'Terlambat'],
                    datasets: [{
                        data: [
                            {{ $statusTransaksi['dipinjam'] }},
                            {{ $statusTransaksi['dikembalikan'] }},
                            {{ $statusTransaksi['terlambat'] }}
                        ],
                        backgroundColor: ['#ffc107', '#198754', '#dc3545']
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });

            // Line Chart: Trend Peminjaman 12 Bulan
            new Chart(document.getElementById('chartTrendPeminjaman'), {
                type: 'line',
                data: {
                    labels: @json($trendPeminjaman->pluck('bulan')),
                    datasets: [{
                        label: 'Jumlah Peminjaman',
                        data: @json($trendPeminjaman->pluck('total')),
                        borderColor: '#6f42c1',
                        backgroundColor: 'rgba(111, 66, 193, 0.15)',
                        fill: true,
                        tension: 0.3
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'top'
                        }
                    }
                }
            });

        </script>

    @endpush

</x-app-layout>