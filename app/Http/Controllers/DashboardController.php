<?php

namespace App\Http\Controllers;

use App\Models\IbuHamil;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik dasar
        $totalIbu = IbuHamil::count();
        $avgUmur = IbuHamil::avg('umur') ?? 0;
        $totalDenganRiwayat = IbuHamil::where('riwayat_kematian', '!=', 'tidak_ada')->count();
        $dataBulanIni = IbuHamil::whereMonth('created_at', Carbon::now()->month)->count();
        $ibuHamils = IbuHamil::paginate(10);
        // Data untuk grafik distribusi umur
        $umurData = [
            'labels' => ['15-20', '21-25', '26-30', '31-35', '36-40', '41-45', '46-50'],
            'data' => [
                IbuHamil::whereBetween('umur', [15, 20])->count(),
                IbuHamil::whereBetween('umur', [21, 25])->count(),
                IbuHamil::whereBetween('umur', [26, 30])->count(),
                IbuHamil::whereBetween('umur', [31, 35])->count(),
                IbuHamil::whereBetween('umur', [36, 40])->count(),
                IbuHamil::whereBetween('umur', [41, 45])->count(),
                IbuHamil::whereBetween('umur', [46, 50])->count(),
            ]
        ];

        // Data untuk grafik riwayat kematian
        $riwayatData = [
            'labels' => [
                'Tidak Ada',
                'Keguguran',
                'Bayi Meninggal < 3 Bulan',
                'Bayi Meninggal < 1 Tahun'
            ],
            'data' => [
                IbuHamil::where('riwayat_kematian', 'tidak_ada')->count(),
                IbuHamil::where('riwayat_kematian', 'keguguran')->count(),
                IbuHamil::where('riwayat_kematian', 'bayi_meninggal_3bulan')->count(),
                IbuHamil::where('riwayat_kematian', 'bayi_meninggal_1tahun')->count(),
            ]
        ];

        // Data untuk grafik trend bulanan (6 bulan terakhir)
        $trendData = $this->getTrendBulanan();

        // Data untuk grafik RT/RW
        $rtRwData = $this->getRtRwData();

        return view('dashboard', compact(
            'ibuHamils',
            'totalIbu',
            'avgUmur',
            'totalDenganRiwayat',
            'dataBulanIni',
            'umurData',
            'riwayatData',
            'trendData',
            'rtRwData'
        ));
    }

    private function getTrendBulanan()
    {
        $bulan = collect([]);
        $data = collect([]);

        // Ambil data 6 bulan terakhir
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $bulan->push($date->format('M Y'));
            
            $count = IbuHamil::whereYear('created_at', $date->year)
                            ->whereMonth('created_at', $date->month)
                            ->count();
            $data->push($count);
        }

        return [
            'labels' => $bulan->toArray(),
            'data' => $data->toArray()
        ];
    }

    private function getRtRwData()
    {
        $rtRwGroups = IbuHamil::select('rt', 'rw')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('rt', 'rw')
            ->orderBy('rt')
            ->orderBy('rw')
            ->get();

        $labels = [];
        $data = [];

        foreach ($rtRwGroups as $group) {
            $labels[] = "RT {$group->rt}/RW {$group->rw}";
            $data[] = $group->total;
        }

        return [
            'labels' => $labels,
            'data' => $data
        ];
    }
}
