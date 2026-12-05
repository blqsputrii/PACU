@extends('layouts.app')

@section('title', 'Manajemen Pegawai')

@section('content')
<div class="py-3">
    <h2 class="fw-bold text-pacu-orange mb-3">Manajemen &amp; <br>Status Pegawai</h2>

    <form method="GET" action="{{ route('pegawai.index') }}" class="d-flex gap-2 mb-4">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau email..." class="form-control rounded-pill">
        <button type="submit" class="btn btn-warning text-white rounded-pill px-4">Cari</button>
    </form>

    <div class="row g-3">
        @forelse ($pegawai as $p)
            <div class="col-md-6">
                <div class="d-flex align-items-center justify-content-between border border-warning rounded-4 px-3 py-2">
                    <div class="d-flex align-items-center gap-3">
                        <i class="bi bi-person-circle fs-3 text-warning"></i>
                        <div>
                            <div class="fw-semibold">{{ $p->nama }}</div>
                            <div class="small text-muted">{{ $p->email }}</div>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('pegawai.status', $p->id_user) }}">
                        @csrf
                        @method('PATCH')
                        @if ($p->status_aktif)
                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-semibold">Nonaktifkan</button>
                        @else
                            <button type="submit" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-semibold">Aktifkan</button>
                        @endif
                    </form>
                </div>
            </div>
        @empty
            <p class="text-center text-muted py-4">Tidak Ada Pegawai di Temukan</p>
        @endforelse
    </div>

    <div class="mt-4">{{ $pegawai->links() }}</div>
</div>
@endsection
