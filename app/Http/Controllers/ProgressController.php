<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProgressRequest;
use App\Models\Evidence;
use App\Models\PointRule;
use App\Models\Prospect;
use App\Models\ProspectActivity;
use App\Models\PropertyCategory;
use App\Models\Verification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProgressController extends Controller
{
    public function create()
    {
        $kategori = PropertyCategory::orderBy('nama_kategori')->get();

        return view('progress.create', compact('kategori'));
    }

    public function store(StoreProgressRequest $request)
    {
        $data = $request->validated();

        $pilihan = [];
        if ($request->boolean('is_merespon')) {
            $pilihan[] = 'merespon';
        }
        if ($request->boolean('is_survey')) {
            $pilihan[] = 'survey';
        }
        if ($request->boolean('is_deal')) {
            $pilihan[] = 'deal';
        }

        $file = $request->file('bukti');
        $path = $file->store('bukti', 'public');

        try {
            DB::transaction(function () use ($data, $pilihan, $file, $path) {
                $prospek = Prospect::create([
                    'tanggal_prospek' => $data['tanggal_prospek'],
                    'domisili' => $data['domisili'],
                    'nama_agen' => $data['nama_agen'],
                    'no_telp_agen' => $data['no_telp_agen'],
                    'no_telp_kantor' => $data['no_telp_kantor'],
                    'id_user' => Auth::id(),
                    'id_kategori' => $data['id_kategori'],
                ]);

                ProspectActivity::create([
                    'is_merespon' => in_array('merespon', $pilihan),
                    'is_survey' => in_array('survey', $pilihan),
                    'is_deal' => in_array('deal', $pilihan),
                    'poin_sementara' => $this->hitungPoin($pilihan, $data['id_kategori']),
                    'id_prospek' => $prospek->id_prospek,
                ]);

                Evidence::create([
                    'nama_file' => $file->getClientOriginalName(),
                    'path_file' => $path,
                    'id_prospek' => $prospek->id_prospek,
                ]);

                Verification::create([
                    'status' => 'Pending',
                    'id_prospek' => $prospek->id_prospek,
                ]);
            });
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($path);
            throw $e;
        }

        return redirect()->route('history.index')
            ->with('success', 'Progres tersimpan dan menunggu verifikasi admin.');
    }

    private function hitungPoin(array $pilihan, $idKategori): int
    {
        $total = 0;

        foreach ($pilihan as $kunci) {
            $aturan = PointRule::where('kunci_aktivitas', $kunci)
                ->where(function ($q) use ($idKategori) {
                    $q->where('id_kategori', $idKategori)->orWhereNull('id_kategori');
                })
                ->orderByRaw('id_kategori is null')
                ->first();

            $total += $aturan->nilai_poin ?? 0;
        }

        return $total;
    }
}
