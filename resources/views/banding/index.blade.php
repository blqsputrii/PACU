@extends('layouts.app')

@section('title', 'Banding')

@section('content')
<div class="py-3">
    <h2 class="fw-bold text-pacu-orange text-center mb-3">Banding Pegawai</h2>

    <div class="d-flex justify-content-center gap-2 mb-3">
        <a href="{{ route('banding.index') }}" class="btn btn-sm rounded-pill {{ request('status') ? 'btn-outline-warning' : 'btn-warning text-white' }}">Semua</a>
        @foreach (['Pending', 'Approved', 'Rejected'] as $s)
            <a href="{{ route('banding.index', ['status' => $s]) }}" class="btn btn-sm rounded-pill {{ request('status') === $s ? 'btn-warning text-white' : 'btn-outline-warning' }}">{{ $s }}</a>
        @endforeach
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr class="border-bottom">
                    <th>Diajukan</th><th>Pegawai</th><th>Nama Agen</th><th>Kategori</th><th>Alasan</th><th>Status</th><th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($banding as $b)
                    <tr>
                        <td>{{ $b->created_at->format('d/m/Y') }}</td>
                        <td>{{ $b->prospek->pegawai->nama ?? '-' }}</td>
                        <td>{{ $b->prospek->nama_agen ?? '-' }}</td>
                        <td>{{ $b->prospek->kategori->nama_kategori ?? '-' }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($b->alasan, 40) }}</td>
                        <td>
                            <span class="badge rounded-pill {{ $b->status === 'Approved' ? 'bg-success' : ($b->status === 'Rejected' ? 'bg-danger' : 'bg-warning text-dark') }}">{{ $b->status }}</span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('banding.show', $b->id_banding) }}" class="btn btn-sm btn-outline-warning rounded-pill px-3 fw-semibold">
                                {{ $b->status === 'Pending' ? 'Putuskan' : 'Detail' }}
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada banding.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $banding->links() }}
</div>
@endsection
