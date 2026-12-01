<?php

namespace App\Http\Controllers;

use App\Models\PointsLedger;
use App\Models\Prospect;
use App\Models\Verification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class VerifikasiController extends Controller
{
    public function index(Request $request)
    {
        $query = Prospect::with(['pegawai', 'kategori', 'verifikasi']);
        if ($request->filled('status')) {
            $status = $request->status;
            $query->whereHas('verifikasi', fn ($q) => $q->where('status', $status));
        }
        $prospects = $query->orderByDesc('tanggal_prospek')
            ->orderByDesc('id_prospek')
            ->paginate(10)
            ->withQueryString();

        return view('verifikasi.index', compact('prospects'));
    }

    public function show($id)
    {
        $prospek = Prospect::with(['pegawai', 'kategori', 'aktivitas', 'bukti', 'verifikasi.admin'])
            ->findOrFail($id);

        return view('verifikasi.show', compact('prospek'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'keputusan' => 'required|in:Approved,Rejected',
            'catatan' => 'nullable|string|max:255',
        ], [
            'keputusan.required' => 'Pilih Approved atau Rejected.',
        ]);

        $hasil = DB::transaction(function () use ($id, $validated) {
            $verifikasi = Verification::where('id_prospek', $id)->lockForUpdate()->firstOrFail();
            if ($verifikasi->status !== 'Pending') {
                return false;
            }

            $prospek = Prospect::with('aktivitas')->findOrFail($id);

            $verifikasi->update([
                'status' => $validated['keputusan'],
                'catatan' => $validated['catatan'] ?? null,
                'waktu_verifikasi' => now(),
                'id_user' => Auth::id(),
            ]);

            if ($validated['keputusan'] === 'Approved') {
                PointsLedger::create([
                    'poin_diperoleh' => $prospek->aktivitas->poin_sementara,
                    'keterangan' => 'Prospek '.$prospek->nama_agen.' disetujui',
                    'waktu_diperoleh' => now(),
                    'id_user' => $prospek->id_user,
                    'id_prospek' => $prospek->id_prospek,
                ]);
            }

            return true;
        });

        if (!$hasil) {
            return redirect()->route('verifikasi.index')
                ->with('error', 'Prospek ini sudah pernah diverifikasi.');
        }

        return redirect()->route('verifikasi.index')
            ->with('success', 'Verifikasi Berhasil.');
    }
}
