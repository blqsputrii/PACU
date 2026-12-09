<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function rekap(Request $request)
    {
        $bulan = (int) $request->input('bulan', now()->month);
        $tahun = (int) $request->input('tahun', now()->year);
        if ($bulan < 1 || $bulan > 12) {
            $bulan = now()->month;
        }

        $rekap = DB::table('property_categories')
            ->leftJoin('prospect', function ($join) use ($bulan, $tahun) {
                $join->on('property_categories.id_kategori', '=', 'prospect.id_kategori')
                    ->whereMonth('prospect.tanggal_prospek', $bulan)
                    ->whereYear('prospect.tanggal_prospek', $tahun);
            })
            ->leftJoin('verifications', 'prospect.id_prospek', '=', 'verifications.id_prospek')
            ->leftJoin('points_ledger', 'prospect.id_prospek', '=', 'points_ledger.id_prospek')
            ->groupBy('property_categories.id_kategori', 'property_categories.nama_kategori')
            ->select(
                'property_categories.nama_kategori',
                DB::raw('COUNT(prospect.id_prospek) as total_prospek'),
                DB::raw("SUM(CASE WHEN verifications.status = 'Approved' THEN 1 ELSE 0 END) as approved"),
                DB::raw("SUM(CASE WHEN verifications.status = 'Rejected' THEN 1 ELSE 0 END) as rejected"),
                DB::raw("SUM(CASE WHEN verifications.status = 'Pending' THEN 1 ELSE 0 END) as pending"),
                DB::raw('COALESCE(SUM(points_ledger.poin_diperoleh), 0) as total_poin')
            )
            ->orderByDesc('total_poin')
            ->orderBy('property_categories.nama_kategori')
            ->get();

        $total = [
            'prospek' => (int) $rekap->sum('total_prospek'),
            'approved' => (int) $rekap->sum('approved'),
            'rejected' => (int) $rekap->sum('rejected'),
            'pending' => (int) $rekap->sum('pending'),
            'poin' => (int) $rekap->sum('total_poin'),
        ];

        return view('laporan.rekap', compact('rekap', 'total', 'bulan', 'tahun'));
    }
}
