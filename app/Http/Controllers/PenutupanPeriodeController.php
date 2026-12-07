<?php

namespace App\Http\Controllers;

use App\Http\Requests\TutupPeriodeRequest;
use App\Models\MonthlyLeaderboard;
use App\Models\PenutupanPeriode;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PenutupanPeriodeController extends Controller
{
    public function index(Request $request)
    {
        $bulan = (int) $request->input('bulan', now()->month);
        $tahun = (int) $request->input('tahun', now()->year);
        $preview = null;
        $sudahDitutup = false;

        if ($request->has('bulan') && $bulan >= 1 && $bulan <= 12) {
            $preview = $this->hitungRanking($bulan, $tahun);
            $sudahDitutup = PenutupanPeriode::where('bulan', $bulan)->where('tahun', $tahun)->exists();
        }

        $riwayat = PenutupanPeriode::with('admin')
            ->orderByDesc('tahun')
            ->orderByDesc('bulan')
            ->paginate(10);

        return view('periode.index', compact('bulan', 'tahun', 'preview', 'sudahDitutup', 'riwayat'));
    }

    public function store(TutupPeriodeRequest $request)
    {
        $bulan = (int) $request->bulan;
        $tahun = (int) $request->tahun;

        try {
            $header = DB::transaction(function () use ($request, $bulan, $tahun) {
                $ranking = $this->hitungRanking($bulan, $tahun);
                $header = PenutupanPeriode::create([
                    'bulan' => $bulan,
                    'tahun' => $tahun,
                    'total_pegawai' => $ranking->count(),
                    'total_poin' => (int) $ranking->sum('total_poin'),
                    'catatan' => $request->catatan,
                    'waktu_penutupan' => now(),
                    'id_user' => Auth::id(),
                ]);

                $urut = 0;
                $peringkat = 0;
                $poinSebelumnya = null;

                foreach ($ranking as $baris) {
                    $urut++;
                    $poin = (int) $baris->total_poin;

                    if ($poin !== $poinSebelumnya) {
                        $peringkat = $urut;
                        $poinSebelumnya = $poin;
                    }

                    MonthlyLeaderboard::create([
                        'bulan' => $bulan,
                        'tahun' => $tahun,
                        'total_poin' => $poin,
                        'peringkat' => $peringkat,
                        'id_user' => $baris->id_user,
                        'id_penutupan' => $header->id_penutupan,
                    ]);
                }

                return $header;
            });
        } catch (UniqueConstraintViolationException $e) {
            return redirect()->route('periode.index')
                ->with('error', 'Periode ini baru saja ditutup oleh admin lain');
        }

        return redirect()->route('periode.show', $header->id_penutupan)
            ->with('success', 'Periode '.$header->nama_periode.' berhasil ditutup');
    }

    public function show($id)
    {
        $periode = PenutupanPeriode::with('admin')->findOrFail($id);

        $detail = MonthlyLeaderboard::with('pegawai')
            ->where('id_penutupan', $periode->id_penutupan)
            ->orderBy('peringkat')
            ->orderBy('id_leaderboard')
            ->get();

        return view('periode.show', compact('periode', 'detail'));
    }

    private function hitungRanking(int $bulan, int $tahun)
    {
        return DB::table('users')
            ->leftJoin('points_ledger', function ($join) use ($bulan, $tahun) {
                $join->on('users.id_user', '=', 'points_ledger.id_user')
                    ->whereMonth('points_ledger.waktu_diperoleh', $bulan)
                    ->whereYear('points_ledger.waktu_diperoleh', $tahun);
            })
            ->where('users.id_role', User::ROLE_PEGAWAI)
            ->where('users.status_aktif', true)
            ->groupBy('users.id_user', 'users.nama')
            ->select('users.id_user', 'users.nama', DB::raw('COALESCE(SUM(points_ledger.poin_diperoleh), 0) as total_poin'))
            ->orderByDesc('total_poin')
            ->orderBy('users.nama')
            ->get();
    }
}
