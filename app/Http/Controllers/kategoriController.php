<?php

namespace App\Http\Controllers;

use App\Http\Requests\KategoriRequest;
use App\Models\PropertyCategory;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index(Request $request)
    {
        $query = PropertyCategory::withCount('prospek');
        if ($request->filled('q')) {
            $query->where('nama_kategori', 'ilike', '%'.$request->q.'%');
        }

        $kategori = $query->orderBy('nama_kategori')->paginate(10)->withQueryString();
        return view('kategori.index', compact('kategori'));
    }

    public function create()
    {
        return view('kategori.create');
    }

    public function store(KategoriRequest $request)
    {
        PropertyCategory::create($request->validated());
        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan');
    }

    public function edit($id)
    {
        $kategori = PropertyCategory::findOrFail($id);
        return view('kategori.edit', compact('kategori'));
    }

    public function update(KategoriRequest $request, $id)
    {
        $kategori = PropertyCategory::findOrFail($id);
        $kategori->update($request->validated());
        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil diperbarui');
    }

    public function destroy($id)
    {
        $kategori = PropertyCategory::findOrFail($id);
        if ($kategori->prospek()->exists()) {
            return redirect()->route('kategori.index')
                ->with('error', 'Kategori "'.$kategori->nama_kategori.'" tidak bisa dihapus karena sudah dipakai prospek');
        }

        if ($kategori->aturanPoin()->exists()) {
            return redirect()->route('kategori.index')
                ->with('error', 'Kategori "'.$kategori->nama_kategori.'" tidak bisa dihapus karena dipakai aturan poin');
        }

        $kategori->delete();
        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil dihapus');
    }
}
