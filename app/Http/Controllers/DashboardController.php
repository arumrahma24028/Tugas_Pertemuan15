<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Anggota;
use App\Models\Transaksi;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Statistik utama digabungkan ke dalam satu array $stats
        $stats = [
            'total_buku'        => Buku::count(),
            'total_anggota'     => Anggota::where('status', 'Aktif')->count(),
            'total_transaksi'   => Transaksi::count(),
            'sedang_dipinjam'   => Transaksi::where('status', 'Dipinjam')->count(),
            'terlambat'         => Transaksi::where('status', 'Dipinjam')
                                            ->where('tanggal_kembali', '<', now())->count(),
            'denda_bulan_ini'   => Transaksi::whereMonth('tanggal_dikembalikan', now()->month)
                                            ->sum('denda'),
            'transaksi_hari_ini'=> Transaksi::whereDate('tanggal_pinjam', today())->count(),
            'buku_tersedia'     => Buku::where('stok', '>', 0)->count(),
        ];

        // 2. Data chart: transaksi 6 bulan terakhir
        $chartData = collect(range(5, 0))->map(function ($i) {
            $date = now()->subMonths($i);
            return [
                'bulan'   => $date->translatedFormat('M Y'),
                'pinjam'  => Transaksi::whereMonth('tanggal_pinjam', $date->month)
                                      ->whereYear('tanggal_pinjam', $date->year)->count(),
                'kembali' => Transaksi::whereMonth('tanggal_dikembalikan', $date->month)
                                      ->whereYear('tanggal_dikembalikan', $date->year)->count(),
            ];
        });

        $warna = [
            '#3B82F6',
            '#10B981',
            '#F59E0B',
            '#EF4444',
            '#8B5CF6',
            '#06B6D4',
            '#EC4899',
        ];

        $kategoriChart = Buku::select(
                'kategori',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('kategori')
            ->get()
            ->values()
            ->map(function ($item, $index) use ($warna) {
                return (object)[
                    'label' => $item->kategori,
                    'total' => $item->total,
                    'warna' => $warna[$index % count($warna)],
                ];
            });

                // 3. Top 5 buku populer (paling sering dipinjam)
                $bukuPopuler = Buku::withCount('transaksis')
                                ->orderByDesc('transaksis_count')
                                ->take(5)->get();

                // 4. Top 5 anggota aktif (paling sering meminjam)
                $anggotaAktif = Anggota::withCount('transaksis')
                                    ->orderByDesc('transaksis_count')
                                    ->take(5)->get();

        // 5. Data Transaksi terbaru
        $recentTransaksi = Transaksi::with(['anggota', 'buku'])
                                    ->latest()->take(5)->get();

        $statusTransaksi = [
            'dipinjam' => Transaksi::where('status', 'Dipinjam')->count(),
            'dikembalikan' => Transaksi::where('status', 'Dikembalikan')->count(),
            'terlambat' => Transaksi::where('status', 'Dipinjam')
                ->where('tanggal_kembali', '<', now())
                ->count(),
        ];

        // Trend Peminjaman 12 Bulan
        $trendPeminjaman = collect(range(11, 0))->map(function ($i) {
            $date = now()->subMonths($i);

            return (object)[
                'bulan' => $date->translatedFormat('M Y'),
                'total' => Transaksi::whereMonth('tanggal_pinjam', $date->month)
                    ->whereYear('tanggal_pinjam', $date->year)
                    ->count(),
            ];
        });

        // 6. Return view dengan compact data baru
        return view('dashboard', compact(
            'stats',
            'chartData',
            'kategoriChart',
            'bukuPopuler',
            'anggotaAktif',
            'recentTransaksi',
            'statusTransaksi',
            'trendPeminjaman'
        ));
    }
}