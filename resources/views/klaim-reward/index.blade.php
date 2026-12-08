@extends('layouts.app')

@section('title', 'Klaim Reward')

@section('content')
<div class="py-3">
    <h2 class="fw-bold text-pacu-orange text-center mb-3">Klaim Reward Pegawai</h2>

    <div class="d-flex justify-content-center gap-2 mb-3">
        <a href="{{ route('klaim.index') }}" class="btn btn-sm rounded-pill {{ request('status') ? 'btn-outline-warning' : 'btn-warning text-white' }}">Semua</a>
        @foreach (['Pending', 'Approved', 'Rejected'] as $s)
            <a href="{{ route('klaim.index', ['status' => $s]) }}" class="btn btn-sm rounded-pill {{ request('status') === $s ? 'btn-warning text-white' : 'btn-outline-warning' }}">{{ $s }}</a>
        @endforeach
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr class="border-bottom"><th>Tanggal</th><th>Pegawai</th><th>Reward</th><th class="text-end">Poin</th><th>Status</th><th>Keputusan</th></tr>
            </thead>
            <tbody>
                @forelse ($klaim as $k)
                    <tr>
                        <td>{{ $k->created_at->format('d/m/Y') }}</td>
                        <td>{{ $k->pegawai->nama ?? '-' }}</td>
                        <td>{{ $k->keterangan }}</td>
                        <td class="text-end fw-semibold">{{ $k->jumlah_poin }}</td>
                        <td>
                            <span class="badge rounded-pill {{ $k->status === 'Approved' ? 'bg-success' : ($k->status === 'Rejected' ? 'bg-danger' : 'bg-warning text-dark') }}">{{ $k->status }}</span>
                        </td>
                        <td style="min-width: 260px">
                            @if ($k->status === 'Pending')
                                <form method="POST" action="{{ route('klaim.update', $k->id_klaim) }}">
                                    @csrf
                                    <input type="text" name="catatan_admin" maxlength="255" placeholder="Catatan (wajib bila ditolak)"
                                           class="form-control form-control-sm rounded-pill mb-1">
                                    <button type="submit" name="keputusan" value="Approved" class="btn btn-sm btn-warning text-white rounded-pill px-3">Approved</button>
                                    <button type="submit" name="keputusan" value="Rejected" class="btn btn-sm btn-outline-danger rounded-pill px-3">Rejected</button>
                                </form>
                            @else
                                <span class="small text-muted">
                                    oleh {{ $k->admin->nama ?? '-' }}@if ($k->catatan_admin) &mdash; {{ $k->catatan_admin }}@endif
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada klaim reward.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @error('catatan_admin') <div class="alert alert-danger rounded-4">{{ $message }}</div> @enderror
    @error('keputusan') <div class="alert alert-danger rounded-4">{{ $message }}</div> @enderror

    {{ $klaim->links() }}
</div>
@endsection
