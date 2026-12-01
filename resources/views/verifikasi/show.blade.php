@extends('layouts.app')

@section('title', 'Verify Progress')

@section('content')
@php $status = $prospek->verifikasi->status ?? 'Pending'; @endphp
<div class="py-3">
    <h2 class="fw-bold text-pacu-orange text-center mb-4">Verify Progress Here!</h2>

    <div class="row g-3">
        <div class="col-md-4"><label class="form-label small">Tanggal</label>
            <input class="form-control rounded-pill" value="{{ $prospek->tanggal_prospek->format('d/m/Y') }}" disabled></div>
        <div class="col-md-4"><label class="form-label small">Kategori Agen</label>
            <input class="form-control rounded-pill" value="{{ $prospek->kategori->nama_kategori ?? '-' }}" disabled></div>
        <div class="col-md-4"><label class="form-label small">Domisili</label>
            <input class="form-control rounded-pill" value="{{ $prospek->domisili }}" disabled></div>
        <div class="col-md-4"><label class="form-label small">Nama Agen</label>
            <input class="form-control rounded-pill" value="{{ $prospek->nama_agen }}" disabled></div>
        <div class="col-md-4"><label class="form-label small">No Telepon Agen</label>
            <input class="form-control rounded-pill" value="{{ $prospek->no_telp_agen }}" disabled></div>
        <div class="col-md-4"><label class="form-label small">No Telepon Kantor</label>
            <input class="form-control rounded-pill" value="{{ $prospek->no_telp_kantor }}" disabled></div>

        <div class="col-12">
            <label class="form-label small d-block">Poin {{ $prospek->pegawai->nama ?? '-' }}</label>
            <div class="row g-3">
                <div class="col-md-4"><div class="form-check border rounded-pill px-5 py-2">
                    <input class="form-check-input" type="checkbox" disabled {{ $prospek->aktivitas?->is_merespon ? 'checked' : '' }}>
                    <label class="form-check-label small">Agen Merespon</label></div></div>
                <div class="col-md-4"><div class="form-check border rounded-pill px-5 py-2">
                    <input class="form-check-input" type="checkbox" disabled {{ $prospek->aktivitas?->is_survey ? 'checked' : '' }}>
                    <label class="form-check-label small">Agen Survey</label></div></div>
                <div class="col-md-4"><div class="form-check border rounded-pill px-5 py-2">
                    <input class="form-check-input" type="checkbox" disabled {{ $prospek->aktivitas?->is_deal ? 'checked' : '' }}>
                    <label class="form-check-label small">Agen Deal</label></div></div>
            </div>
            <p class="small text-muted mt-2 mb-0">Total Poin Bila di Setujui: <strong>{{ $prospek->aktivitas->poin_sementara ?? 0 }}</strong></p>
        </div>

        <div class="col-12">
            <label class="form-label small d-block">Bukti Pendukung</label>
            @if ($prospek->bukti)
                <a href="{{ asset('storage/'.$prospek->bukti->path_file) }}" target="_blank" class="d-inline-flex align-items-center gap-2 text-decoration-none">
                    <i class="bi bi-file-earmark-image"></i> {{ $prospek->bukti->nama_file }}
                </a>
                <div class="mt-2">
                    <img src="{{ asset('storage/'.$prospek->bukti->path_file) }}" alt="Bukti" class="img-thumbnail" style="max-height:220px" onerror="this.style.display='none'">
                </div>
            @else
                <span class="text-muted small">Tidak Ada Bukti</span>
            @endif
        </div>

        <div class="col-12">
            @if ($status === 'Pending')
                <form method="POST" action="{{ route('verifikasi.update', $prospek->id_prospek) }}">
                    @csrf
                    <label class="form-label small">Catatan (opsional)</label>
                    <input type="text" name="catatan" value="{{ old('catatan') }}" maxlength="255" class="form-control rounded-pill mb-3">
                    @error('keputusan') <div class="text-danger small mb-2">{{ $message }}</div> @enderror
                    <div class="text-end">
                        <a href="{{ route('verifikasi.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Kembali</a>
                        <button type="submit" name="keputusan" value="Approved" class="btn btn-warning text-white rounded-pill px-4 fw-semibold">Approved</button>
                        <button type="submit" name="keputusan" value="Rejected" class="btn btn-warning text-white rounded-pill px-4 fw-semibold">Rejected</button>
                    </div>
                </form>
            @else
                <div class="alert alert-secondary rounded-4">
                    Sudah di Verifikasi: <strong>{{ $status }}</strong>
                    oleh {{ $prospek->verifikasi->admin->nama ?? '-' }}
                    @if ($prospek->verifikasi->catatan) &mdash; {{ $prospek->verifikasi->catatan }} @endif
                </div>
                <a href="{{ route('verifikasi.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Kembali</a>
            @endif
        </div>
    </div>
</div>
@endsection
