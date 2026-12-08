<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreKlaimRequest;
use App\Models\KlaimReward;
use App\Models\PointsLedger;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RewardController extends Controller
{
    public function index()
    {
        $idUser = Auth::id();
        $saldo = (int) PointsLedger::where('id_user', $idUser)->sum('poin_diperoleh');
        $ditahan = (int) KlaimReward::where('id_user', $idUser)->where('status', 'Pending')->sum('jumlah_poin');
        $tersedia = $saldo - $ditahan;

        $riwayat = KlaimReward::where('id_user', $idUser)
            ->orderByDesc('id_klaim')
            ->paginate(10);

        return view('reward.index', compact('saldo', 'ditahan', 'tersedia', 'riwayat'));
    }

    public function store(StoreKlaimRequest $request)
    {
        $idUser = Auth::id();

        $hasil = DB::transaction(function () use ($request, $idUser) {
            User::where('id_user', $idUser)->lockForUpdate()->firstOrFail();
            $saldo = (int) PointsLedger::where('id_user', $idUser)->sum('poin_diperoleh');
            $ditahan = (int) KlaimReward::where('id_user', $idUser)->where('status', 'Pending')->sum('jumlah_poin');
            $tersedia = $saldo - $ditahan;
            if ($request->jumlah_poin > $tersedia) {
                return $tersedia;
            }

            KlaimReward::create([
                'jumlah_poin' => $request->jumlah_poin,
                'keterangan' => $request->keterangan,
                'status' => 'Pending',
                'id_user' => $idUser,
            ]);

            return true;
        });

        if ($hasil !== true) {
            return back()->withInput()
                ->withErrors(['jumlah_poin' => 'Poin tidak cukup. Poin yang bisa dipakai: '.max($hasil, 0).'.']);
        }

        return redirect()->route('reward.index')
            ->with('success', 'Klaim reward diajukan, menunggu persetujuan admin');
    }
}
