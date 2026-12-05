<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('id_role', User::ROLE_PEGAWAI);

        if ($request->filled('q')) {
            $kata = $request->q;
            $query->where(function ($q) use ($kata) {
                $q->where('nama', 'ilike', "%{$kata}%")
                    ->orWhere('email', 'ilike', "%{$kata}%");
            });
        }

        $pegawai = $query->orderBy('nama')->paginate(10)->withQueryString();

        return view('pegawai.index', compact('pegawai'));
    }

    public function ubahStatus($id)
    {
        $pegawai = User::where('id_role', User::ROLE_PEGAWAI)->findOrFail($id);

        $pegawai->update(['status_aktif' => !$pegawai->status_aktif]);

        $pesan = $pegawai->status_aktif ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('pegawai.index')
            ->with('success', "Akun {$pegawai->nama} berhasil {$pesan}.");
    }
}
