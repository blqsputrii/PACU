@extends('layouts.app')

@section('title', 'Aturan Poin')

@section('content')
<div class="py-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold text-pacu-orange mb-0">Aturan Poin</h2>
        <a href="{{ route('aturan-poin.create') }}" class="btn btn-warning text-white rounded-pill px-4 fw-semibold">
            <i class="bi bi-plus-lg"></i> Tambah
        </a>
    </div>

    <form method="GET" action="{{ route('aturan-poin.index') }}" class="d-flex gap-2 mb-4">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau jenis aktivitas..." class="form-control rounded-pill">
        <button type="submit" class="btn btn-warning text-white rounded-pill px-4">Cari</button>
    </form>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr class="border-bottom">
                    <th>Nama aturan</th>
                    <th>Jenis aktivitas</th>
                    <th>Kategori</th>
                    <th class="text-end">Poin</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($aturan as $a)
                    <tr>
                        <td>{{ $a->label_aktivitas }}</td>
                        <td><span class="badge bg-warning text-dark rounded-pill">{{ $a->kunci_aktivitas }}</span></td>
                        <td>{{ $a->kategori->nama_kategori ?? 'Semua kategori' }}</td>
                        <td class="text-end fw-semibold">{{ $a->nilai_poin }}</td>
                        <td class="text-end">
                            <a href="{{ route('aturan-poin.edit', $a->id_aturan) }}" class="btn btn-sm btn-outline-warning rounded-pill px-3">Ubah</a>
                            <form method="POST" action="{{ route('aturan-poin.destroy', $a->id_aturan) }}" class="d-inline"
                                  onsubmit="return confirm('Hapus aturan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada aturan poin.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $aturan->links() }}
</div>
@endsection
