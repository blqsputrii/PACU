@extends('layouts.app')

@section('title', 'Laporan Rekap')

@section('content')
<div class="py-3">
    <h2 class="fw-bold text-pacu-orange mb-1">Laporan Rekap per Kategori</h2>
    <p class="text-muted small">Jumlah prospek menurut status verifikasi dan total poin sah, per kategori properti.</p>

    <form method="GET" action="{{ route('laporan.rekap') }}" class="row g-2 mb-4">
        <div class="col-md-4">
            <select name="bulan" class="form-select rounded-pill">
                @foreach (\App\Models\PenutupanPeriode::NAMA_BULAN as $no => $nama)
                    <option value="{{ $no }}" @selected($bulan === $no)>{{ $nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <select name="tahun" class="form-select rounded-pill">
                @foreach (range(now()->year, now()->year - 3) as $t)
                    <option value="{{ $t }}" @selected($tahun === $t)>{{ $t }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <button type="submit" class="btn btn-warning text-white rounded-pill px-4 w-100">Tampilkan</button>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr class="border-bottom">
                    <th>Kategori</th>
                    <th class="text-end">Prospek</th>
                    <th class="text-end">Approved</th>
                    <th class="text-end">Pending</th>
                    <th class="text-end">Rejected</th>
                    <th class="text-end">Total poin</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rekap as $r)
                    <tr>
                        <td>{{ $r->nama_kategori }}</td>
                        <td class="text-end">{{ $r->total_prospek }}</td>
                        <td class="text-end">{{ $r->approved }}</td>
                        <td class="text-end">{{ $r->pending }}</td>
                        <td class="text-end">{{ $r->rejected }}</td>
                        <td class="text-end fw-semibold">{{ number_format($r->total_poin, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada kategori</td></tr>
                @endforelse
            </tbody>
            @if ($rekap->isNotEmpty())
                <tfoot>
                    <tr class="border-top fw-bold">
                        <td>Total</td>
                        <td class="text-end">{{ $total['prospek'] }}</td>
                        <td class="text-end">{{ $total['approved'] }}</td>
                        <td class="text-end">{{ $total['pending'] }}</td>
                        <td class="text-end">{{ $total['rejected'] }}</td>
                        <td class="text-end">{{ number_format($total['poin'], 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            @endif
        </table>
    </div>
</div>
@endsection
