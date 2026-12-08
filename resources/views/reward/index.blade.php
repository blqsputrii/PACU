@extends('layouts.app')

@section('title', 'Klaim Reward')

@section('content')
<div class="py-3">
    <h2 class="fw-bold text-pacu-orange text-center mb-4">Klaim Reward</h2>

    <div class="row g-3 mb-4 text-center">
        <div class="col-md-4"><div class="border border-warning rounded-4 py-3">
            <div class="small text-muted">Saldo poin</div><div class="fs-3 fw-bold">{{ number_format($saldo, 0, ',', '.') }}</div></div></div>
        <div class="col-md-4"><div class="border rounded-4 py-3">
            <div class="small text-muted">Ditahan (klaim Pending)</div><div class="fs-3 fw-bold">{{ number_format($ditahan, 0, ',', '.') }}</div></div></div>
        <div class="col-md-4"><div class="border border-success rounded-4 py-3">
            <div class="small text-muted">Bisa diklaim</div><div class="fs-3 fw-bold text-success">{{ number_format($tersedia, 0, ',', '.') }}</div></div></div>
    </div>

    <form method="POST" action="{{ route('reward.store') }}" class="row g-2 mb-4">
        @csrf
        <div class="col-md-3">
            <input type="number" name="jumlah_poin" min="1" value="{{ old('jumlah_poin') }}" placeholder="Jumlah poin"
                   class="form-control rounded-pill @error('jumlah_poin') is-invalid @enderror">
            @error('jumlah_poin') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6">
            <input type="text" name="keterangan" value="{{ old('keterangan') }}" maxlength="255" placeholder="Reward yang diminta (mis. voucher belanja)"
                   class="form-control rounded-pill @error('keterangan') is-invalid @enderror">
            @error('keterangan') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-warning text-white rounded-pill px-4 w-100 fw-semibold">Ajukan klaim</button>
        </div>
    </form>

    <h5 class="fw-semibold">Riwayat klaim</h5>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr class="border-bottom"><th>Tanggal</th><th>Reward</th><th class="text-end">Poin</th><th>Status</th><th>Catatan admin</th></tr>
            </thead>
            <tbody>
                @forelse ($riwayat as $r)
                    <tr>
                        <td>{{ $r->created_at->format('d/m/Y') }}</td>
                        <td>{{ $r->keterangan }}</td>
                        <td class="text-end">{{ $r->jumlah_poin }}</td>
                        <td>
                            <span class="badge rounded-pill {{ $r->status === 'Approved' ? 'bg-success' : ($r->status === 'Rejected' ? 'bg-danger' : 'bg-warning text-dark') }}">{{ $r->status }}</span>
                        </td>
                        <td>{{ $r->catatan_admin ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada klaim.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $riwayat->links() }}
</div>
@endsection
