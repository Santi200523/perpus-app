<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Member;
use App\Models\Loan;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        $jumlahBuku = Book::count();
        $jumlahAnggota = Member::count();

        $sedangDipinjam = Loan::where('status', 'dipinjam')->count();

        $peminjamanHariIni = Loan::whereDate('tanggal_pinjam', today())->count();

        $totalDenda = Loan::sum('denda') + Loan::where('status', 'dipinjam')->get()->sum('perkiraan_denda');

        $grafik = Loan::selectRaw("DATE_FORMAT(tanggal_pinjam, '%Y-%m') as periode, COUNT(*) as total")
            ->where('tanggal_pinjam', '>=', now()->subMonths(11)->startOfMonth())
            ->groupBy('periode')
            ->orderBy('periode')
            ->get();

        $labels = [];
        $data = [];

        for ($i = 11; $i >= 0; $i--) {
            $tanggal = now()->subMonths($i);
            $periode = $tanggal->format('Y-m');

            $labels[] = $tanggal->translatedFormat('M Y');

            $item = $grafik->firstWhere('periode', $periode);

            $data[] = $item ? $item->total : 0;
        }
        return Inertia::render('Dashboard', [
            'jumlahBuku' => $jumlahBuku,
            'jumlahAnggota' => $jumlahAnggota,
            'sedangDipinjam' => $sedangDipinjam,
            'peminjamanHariIni' => $peminjamanHariIni,
            'totalDenda' => $totalDenda,
            'grafikLabels' => $labels,
            'grafikData' => $data,
        ]);
    }
}