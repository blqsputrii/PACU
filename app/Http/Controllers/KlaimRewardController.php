<?php

namespace App\Http\Controllers;

use App\Models\KlaimReward;
use App\Models\PointsLedger;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KlaimRewardController extends Controller
{
    public function index(Request $request)
    {
        $query = KlaimReward::with(['pegawai', 'admin']);
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $klaim = $query->orderByRaw("case when status = 'Pending' then 0 else 1 end")
            ->orderByDesc('id_klaim')
            ->paginate(10)
            ->withQueryString();
        return view('klaim-reward.index', compact('klaim'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'keputusan' => 'required|in:Approved,Rejected',
            'catatan_admin' => 'required_if:keputusan,Rejected|nullable|string|max:255',
        ], [
            'keputusan.required' => 'Pilih Approved atau Rejected.',
            'catatan_admin.required_if' => 'Catatan wajib diisi bila klaim ditolak.',
        ]);

        $hasil = DB::transaction(function () use ($id, $validated) {
            $klaim = KlaimReward::where('id_klaim', $id)->lockForUpdate()->firstOrFail();

            if ($klaim->status !== 'Pending') {
                return 'sudah';
            }

            $idPoin = null;
            if ($validated['keputusan'] === 'Approved') {
                User::where('id_user', $klaim->id_user)->lockForUpdate()->firstOrFail();
                $saldo = (int) PointsLedger::where('id_user', $klaim->id_user)->sum('poin_diperoleh');
                if ($saldo < $klaim->jumlah_poin) {
                    return 'saldo';
                }

                $ledger = PointsLedger::create([
                    'poin_diperoleh' => -$klaim->jumlah_poin,
                    'keterangan' => 'Klaim reward: '.$klaim->keterangan,
                    'waktu_diperoleh' => now(),
                    'id_user' => $klaim->id_user,
                    'id_prospek' => null,
                ]);
                $idPoin = $ledger->id_poin;
            }

            $klaim->update([
                'status' => $validated['keputusan'],
                'catatan_admin' => $validated['catatan_admin'] ?? null,
                'waktu_keputusan' => now(),
                'id_admin' => Auth::id(),
                'id_poin' => $idPoin,
            ]);

            return 'ok';
        });

        if ($hasil === 'sudah') {
            return redirect()->route('klaim.index')->with('error', 'Klaim ini sudah pernah diputuskan');
        }

        if ($hasil === 'saldo') {
            return redirect()->route('klaim.index')
                ->with('error', 'Saldo poin pegawai sudah tidak cukup untuk klaim ini. Tolak klaim atau minta pegawai mengajukan ulang');
        }

        return redirect()->route('klaim.index')->with('success', 'Keputusan klaim berhasil disimpan');
    }
}
