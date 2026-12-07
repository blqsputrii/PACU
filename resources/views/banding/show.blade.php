@extends('layouts.app')

@section('title', 'Keputusan Banding')

@section('content')
@php $p = $banding->prospek; @endphp
<div class="py-3">
    <h2 class="fw-bold text-pacu-orange text-center mb-4">Keputusan Banding</h2>

    <div class="row g-3">
        <div class="col-md-4"><label class="form-label small">Pegawai</label>
            <input class="form-control rounded-pill" value="{{ $p->pegawai->nama ?? '-' }}" disabled></div>
        <div class="col-md-4"><label class="form-label small">Nama Agen</label>
            <input class="form-control rounded-pill" value="{{ $p->nama_agen }}" disabled></div>
        <div class="col-md-4"><label class="form-label small">Kategori Agen</label>
            <input class="form-control rounded-pill" value="{{ $p->kategori->nama_kategori ?? '-' }}" disabled></div>

        <div class="col-12">
            <label class="form-label small">Alasan penolakan sebelumnya</label>
            <div class="form-control rounded-4 bg-light">
                {{ $p->verifikasi->catatan ?? '-' }}
                <span class="text-muted small">(oleh {{ $p->verifikasi->admin->nama ?? '-' }})</span>
            </div>
        </div>

        <div class="col-12">
            <label class="form-label small">Alasan banding</label>
            <div class="form-control rounded-4 bg-light">{{ $banding->alasan }}</div>
            <p class="small text-muted mt-2 mb-0">Poin bila diterima: <strong>{{ $p->aktivitas->poin_sementara ?? 0 }}</strong></p>
        </div>

        @if ($p->bukti)
            <div class="col-12">
                <label class="form-label small d-block">Bukti pendukung</label>
                <a href="{{ asset('storage/'.$p->bukti->path_file) }}" target="_blank" class="text-decoration-none">
                    <i class="bi bi-file-earmark-image"></i> {{ $p->bukti->nama_file }}
                </a>
            </div>
        @endif

        <div class="col-12">
            @if ($banding->status === 'Pending')
                <form method="POST" action="{{ route('banding.update', $banding->id_banding) }}">
                    @csrf
                    <label class="form-label small">Catatan (wajib bila ditolak)</label>
                    <input type="text" name="catatan_admin" value="{{ old('catatan_admin') }}" maxlength="255"
                           class="form-control rounded-pill mb-2 @error('catatan_admin') is-invalid @enderror">
                    @error('catatan_admin') <div class="text-danger small mb-2">{{ $message }}</div> @enderror
                    @error('keputusan') <div class="text-danger small mb-2">{{ $message }}</div> @enderror
                    <div class="text-end mt-3">
                        <a href="{{ route('banding.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Kembali</a>
                        <button type="submit" name="keputusan" value="Approved" class="btn btn-warning text-white rounded-pill px-4 fw-semibold">Approved</button>
                        <button type="submit" name="keputusan" value="Rejected" class="btn btn-warning text-white rounded-pill px-4 fw-semibold">Rejected</button>
                    </div>
                </form>
            @else
                <div class="alert alert-secondary rounded-4">
                    Sudah diputuskan: <strong>{{ $banding->status }}</strong> oleh {{ $banding->admin->nama ?? '-' }}
                    @if ($banding->catatan_admin) &mdash; {{ $banding->catatan_admin }} @endif
                </div>
                <a href="{{ route('banding.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Kembali</a>
            @endif
        </div>
    </div>
</div>
@endsection
