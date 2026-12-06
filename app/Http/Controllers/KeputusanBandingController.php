<?php

namespace App\Http\Controllers;

use App\Models\Banding;
use App\Models\PointsLedger;
use App\Models\Verification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KeputusanBandingController extends Controller
{
    public function index(Request $request)
    {
        $query = Banding::with(['prospek.pegawai', 'prospek.kategori']);
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $banding = $query->orderByRaw("case when status = 'Pending' then 0 else 1 end")
            ->orderByDesc('id_banding')
            ->paginate(10)
            ->withQueryString();
        return view('banding.index', compact('banding'));
    }

    public function show($id)
    {
        $banding = Banding::with(['prospek.pegawai', 'prospek.kategori', 'prospek.aktivitas', 'prospek.bukti', 'prospek.verifikasi.admin', 'admin'])
            ->findOrFail($id);
        return view('banding.show', compact('banding'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'keputusan' => 'required|in:Approved,Rejected',
            'catatan_admin' => 'required_if:keputusan,Rejected|nullable|string|max:255',
        ], [
            'keputusan.required' => 'Pilih Approved atau Rejected',
            'catatan_admin.required_if' => 'Catatan wajib diisi bila banding ditolak',
        ]);

        $hasil = DB::transaction(function () use ($id, $validated) {
            $banding = Banding::where('id_banding', $id)->lockForUpdate()->firstOrFail();
            if ($banding->status !== 'Pending') {
                return false;
            }

            $banding->update([
                'status' => $validated['keputusan'],
                'catatan_admin' => $validated['catatan_admin'] ?? null,
                'waktu_keputusan' => now(),
                'id_user' => Auth::id(),
            ]);

            if ($validated['keputusan'] === 'Approved') {
                $verifikasi = Verification::where('id_prospek', $banding->id_prospek)->lockForUpdate()->firstOrFail();
                $prospek = $banding->prospek()->with('aktivitas')->firstOrFail();
                $verifikasi->update([
                    'status' => 'Approved',
                    'catatan' => 'Disetujui lewat banding',
                    'waktu_verifikasi' => now(),
                    'id_user' => Auth::id(),
                ]);

                if (!PointsLedger::where('id_prospek', $prospek->id_prospek)->exists()) {
                    PointsLedger::create([
                        'poin_diperoleh' => $prospek->aktivitas->poin_sementara,
                        'keterangan' => 'Prospek '.$prospek->nama_agen.' disetujui lewat banding',
                        'waktu_diperoleh' => now(),
                        'id_user' => $prospek->id_user,
                        'id_prospek' => $prospek->id_prospek,
                    ]);
                }
            }

            return true;
        });

        if (!$hasil) {
            return redirect()->route('banding.index')
                ->with('error', 'Banding ini sudah pernah diputuskan');
        }

        return redirect()->route('banding.index')
            ->with('success', 'Keputusan banding berhasil disimpan');
    }
}
