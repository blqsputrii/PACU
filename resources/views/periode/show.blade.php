@extends('layouts.app')

@section('title', 'Detail Periode')

@section('content')
<div class="py-3">
    <h2 class="fw-bold text-pacu-orange mb-1">Peringkat {{ $periode->nama_periode }}</h2>
    <p class="text-muted small">
        Ditutup oleh {{ $periode->admin->nama ?? '-' }} pada {{ $periode->waktu_penutupan->format('d/m/Y H:i') }}
        &middot; {{ $periode->total_pegawai }} pegawai &middot; total {{ $periode->total_poin }} poin
        @if ($periode->catatan) &middot; {{ $periode->catatan }} @endif
    </p>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr class="border-bottom"><th>Peringkat</th><th>Pegawai</th><th class="text-end">Total poin</th></tr></thead>
            <tbody>
                @forelse ($detail as $d)
                    <tr>
                        <td class="fw-bold">{{ $d->peringkat }}</td>
                        <td>{{ $d->pegawai->nama ?? '-' }}</td>
                        <td class="text-end fw-semibold">{{ $d->total_poin }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-center text-muted py-4">Tidak ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <a href="{{ route('periode.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Kembali</a>
</div>
@endsection
