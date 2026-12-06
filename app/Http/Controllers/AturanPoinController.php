<?php

namespace App\Http\Controllers;

use App\Http\Requests\AturanPoinRequest;
use App\Models\PointRule;
use App\Models\PropertyCategory;
use Illuminate\Http\Request;

class AturanPoinController extends Controller
{
    public function index(Request $request)
    {
        $query = PointRule::with('kategori');

        if ($request->filled('q')) {
            $kata = $request->q;
            $query->where(function ($q) use ($kata) {
                $q->where('label_aktivitas', 'ilike', "%{$kata}%")
                    ->orWhere('kunci_aktivitas', 'ilike', "%{$kata}%");
            });
        }

        $aturan = $query->orderBy('kunci_aktivitas')
            ->orderBy('id_aturan')
            ->paginate(10)
            ->withQueryString();

        return view('aturan-poin.index', compact('aturan'));
    }

    public function create()
    {
        $kategori = PropertyCategory::orderBy('nama_kategori')->get();

        return view('aturan-poin.create', compact('kategori'));
    }

    public function store(AturanPoinRequest $request)
    {
        PointRule::create($request->validated());

        return redirect()->route('aturan-poin.index')
            ->with('success', 'Aturan poin berhasil ditambahkan');
    }

    public function edit($id)
    {
        $aturan = PointRule::findOrFail($id);
        $kategori = PropertyCategory::orderBy('nama_kategori')->get();

        return view('aturan-poin.edit', compact('aturan', 'kategori'));
    }

    public function update(AturanPoinRequest $request, $id)
    {
        $aturan = PointRule::findOrFail($id);
        $aturan->update($request->validated());

        return redirect()->route('aturan-poin.index')
            ->with('success', 'Aturan poin berhasil diperbarui');
    }

    public function destroy($id)
    {
        $aturan = PointRule::findOrFail($id);
        $jumlahSejenis = PointRule::where('kunci_aktivitas', $aturan->kunci_aktivitas)->count();
        if ($jumlahSejenis <= 1) {
            return redirect()->route('aturan-poin.index')
                ->with('error', 'Aturan ini tidak bisa dihapus karena satu-satunya aturan untuk aktivitas '.$aturan->label_aktivitas.'.');
        }

        $aturan->delete();

        return redirect()->route('aturan-poin.index')
            ->with('success', 'Aturan poin berhasil dihapus');
    }
}
