@extends('layouts.app')

@section('title', 'Manajemen Pegawai')

@section('content')
<div class="py-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold text-pacu-orange mb-0">Manajemen &amp; <br>Status Pegawai</h2>
        <a href="{{ route('pegawai.create') }}" class="btn btn-warning text-white rounded-pill px-4 fw-semibold">
            <i class="bi bi-plus-lg"></i> Tambah
        </a>
    </div>

    <form method="GET" action="{{ route('pegawai.index') }}" class="d-flex gap-2 mb-4">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau email..." class="form-control rounded-pill">
        <button type="submit" class="btn btn-warning text-white rounded-pill px-4">Cari</button>
    </form>

    <div class="row g-3">
        @forelse ($pegawai as $p)
            <div class="col-md-6">
                <div class="border border-warning rounded-4 px-3 py-2">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <i class="bi bi-person-circle fs-3 text-warning"></i>
                        <div class="flex-grow-1">
                            <div class="fw-semibold">{{ $p->nama }}
                                @unless ($p->status_aktif) <span class="badge bg-secondary rounded-pill">Nonaktif</span> @endunless
                            </div>
                            <div class="small text-muted">{{ $p->email }}</div>
                        </div>
                    </div>
                    <div class="d-flex flex-wrap gap-2 justify-content-end">
                        <form method="POST" action="{{ route('pegawai.status', $p->id_user) }}">
                            @csrf
                            @method('PATCH')
                            @if ($p->status_aktif)
                                <button type="submit" class="btn btn-sm btn-outline-secondary rounded-pill px-3">Nonaktifkan</button>
                            @else
                                <button type="submit" class="btn btn-sm btn-outline-success rounded-pill px-3">Aktifkan</button>
                            @endif
                        </form>
                        <a href="{{ route('pegawai.edit', $p->id_user) }}" class="btn btn-sm btn-outline-warning rounded-pill px-3">Ubah</a>
                        <form method="POST" action="{{ route('pegawai.destroy', $p->id_user) }}" onsubmit="return confirm('Hapus pegawai ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-center text-muted py-4">Tidak ada pegawai ditemukan.</p>
        @endforelse
    </div>

    <div class="mt-4">{{ $pegawai->links() }}</div>
</div>
@endsection
