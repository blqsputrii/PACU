<?php

namespace App\Http\Controllers;

use App\Http\Requests\PegawaiRequest;
use App\Models\User;
use Illuminate\Database\QueryException;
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

    public function create()
    {
        return view('pegawai.create');
    }

    public function store(PegawaiRequest $request)
    {
        User::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => $request->password,
            'id_role' => User::ROLE_PEGAWAI,
            'status_aktif' => true,
        ]);

        return redirect()->route('pegawai.index')
            ->with('success', 'Pegawai berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $pegawai = $this->cariPegawai($id);

        return view('pegawai.edit', compact('pegawai'));
    }

    public function update(PegawaiRequest $request, $id)
    {
        $pegawai = $this->cariPegawai($id);
        $data = $request->only('nama', 'email');
        if ($request->filled('password')) {
            $data['password'] = $request->password;
        }

        $pegawai->update($data);
        return redirect()->route('pegawai.index')
            ->with('success', 'Data pegawai berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $pegawai = $this->cariPegawai($id);
        if ($pegawai->prospek()->exists() || $pegawai->poin()->exists() || $pegawai->leaderboard()->exists()) {
            return redirect()->route('pegawai.index')
                ->with('error', $pegawai->nama.' tidak bisa dihapus karena sudah punya data prospek/poin. Nonaktifkan saja akunnya.');
        }

        try {
            $pegawai->delete();
        } catch (QueryException $e) {
            return redirect()->route('pegawai.index')
                ->with('error', $pegawai->nama.' tidak bisa dihapus karena masih dipakai data lain. Nonaktifkan saja akunnya.');
        }

        return redirect()->route('pegawai.index')
            ->with('success', 'Pegawai berhasil dihapus.');
    }

    public function ubahStatus($id)
    {
        $pegawai = $this->cariPegawai($id);

        $pegawai->update(['status_aktif' => !$pegawai->status_aktif]);

        $pesan = $pegawai->status_aktif ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('pegawai.index')
            ->with('success', "Akun {$pegawai->nama} berhasil {$pesan}.");
    }

    private function cariPegawai($id)
    {
        return User::where('id_role', User::ROLE_PEGAWAI)->findOrFail($id);
    }
}
