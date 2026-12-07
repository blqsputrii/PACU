@extends('layouts.app')

@section('title', 'Tutup Periode')

@section('content')
<div class="py-3">
    <h2 class="fw-bold text-pacu-orange mb-3">Penutupan Periode</h2>
    <p class="text-muted small">Penutupan menyimpan peringkat akhir satu bulan sebagai arsip (tidak bisa diulang untuk bulan yang sama).</p>

    <form method="GET" action="{{ route('periode.index') }}" class="row g-2 mb-4">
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
            <button type="submit" class="btn btn-warning text-white rounded-pill px-4 w-100">Pratinjau</button>
        </div>
    </form>

    @if ($preview !== null)
        <h5 class="fw-semibold">Pratinjau {{ \App\Models\PenutupanPeriode::NAMA_BULAN[$bulan] }} {{ $tahun }}</h5>
        <div class="table-responsive mb-3">
            <table class="table align-middle">
                <thead><tr class="border-bottom"><th>#</th><th>Pegawai</th><th class="text-end">Total poin</th></tr></thead>
                <tbody>
                    @forelse ($preview as $i => $baris)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $baris->nama }}</td>
                            <td class="text-end fw-semibold">{{ $baris->total_poin }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted py-3">Tidak ada pegawai aktif.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($sudahDitutup)
            <div class="alert alert-secondary rounded-4">Periode ini sudah ditutup.</div>
        @else
            <form method="POST" action="{{ route('periode.store') }}" onsubmit="return confirm('Tutup periode ini? Tindakan ini tidak bisa diulang.')">
                @csrf
                <input type="hidden" name="bulan" value="{{ $bulan }}">
                <input type="hidden" name="tahun" value="{{ $tahun }}">
                <input type="text" name="catatan" value="{{ old('catatan') }}" maxlength="255" placeholder="Catatan (opsional)" class="form-control rounded-pill mb-2">
                @error('bulan') <div class="text-danger small mb-2">{{ $message }}</div> @enderror
                @error('tahun') <div class="text-danger small mb-2">{{ $message }}</div> @enderror
                <div class="text-end">
                    <button type="submit" class="btn btn-warning text-white rounded-pill px-4 fw-semibold">Tutup periode</button>
                </div>
            </form>
        @endif
    @else
        @error('bulan') <div class="alert alert-danger rounded-4">{{ $message }}</div> @enderror
        @error('tahun') <div class="alert alert-danger rounded-4">{{ $message }}</div> @enderror
    @endif

    <h5 class="fw-semibold mt-4">Riwayat penutupan</h5>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr class="border-bottom">
                    <th>Periode</th><th>Ditutup oleh</th><th>Waktu</th>
                    <th class="text-end">Pegawai</th><th class="text-end">Total poin</th><th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($riwayat as $r)
                    <tr>
                        <td>{{ $r->nama_periode }}</td>
                        <td>{{ $r->admin->nama ?? '-' }}</td>
                        <td>{{ $r->waktu_penutupan->format('d/m/Y H:i') }}</td>
                        <td class="text-end">{{ $r->total_pegawai }}</td>
                        <td class="text-end">{{ $r->total_poin }}</td>
                        <td class="text-end"><a href="{{ route('periode.show', $r->id_penutupan) }}" class="btn btn-sm btn-outline-warning rounded-pill px-3">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada periode yang ditutup.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $riwayat->links() }}
</div>
@endsection
