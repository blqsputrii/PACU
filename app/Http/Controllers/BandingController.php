<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBandingRequest;
use App\Models\Banding;
use App\Models\Prospect;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\Auth;

class BandingController extends Controller
{
    public function create($id)
    {
        $prospek = $this->ambilProspekMilikSendiri($id);

        if ($pesan = $this->alasanTidakBisa($prospek)) {
            return redirect()->route('history.index')->with('error', $pesan);
        }

        return view('banding.create', compact('prospek'));
    }

    public function store(StoreBandingRequest $request, $id)
    {
        $prospek = $this->ambilProspekMilikSendiri($id);

        if ($pesan = $this->alasanTidakBisa($prospek)) {
            return redirect()->route('history.index')->with('error', $pesan);
        }

        try {
            Banding::create([
                'alasan' => $request->alasan,
                'status' => 'Pending',
                'id_prospek' => $prospek->id_prospek,
            ]);
        } catch (UniqueConstraintViolationException $e) {
            return redirect()->route('history.index')
                ->with('error', 'Banding untuk prospek ini sudah pernah diajukan');
        }

        return redirect()->route('history.index')
            ->with('success', 'Banding berhasil diajukan, menunggu keputusan admin');
    }

    private function ambilProspekMilikSendiri($id)
    {
        return Prospect::with(['kategori', 'verifikasi', 'banding'])
            ->where('id_user', Auth::id())
            ->findOrFail($id);
    }

    private function alasanTidakBisa(Prospect $prospek): ?string
    {
        if (($prospek->verifikasi->status ?? 'Pending') !== 'Rejected') {
            return 'Banding hanya bisa diajukan untuk prospek yang ditolak';
        }

        if ($prospek->banding) {
            return 'Banding untuk prospek ini sudah pernah diajukan';
        }

        return null;
    }
}
