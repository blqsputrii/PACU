@extends('layouts.app')

@section('title', 'Ajukan Banding')

@section('content')
<div class="py-3">
    <h2 class="fw-bold text-pacu-orange text-center mb-4">Ajukan Banding</h2>

    <div class="alert alert-light border rounded-4">
        <div><strong>{{ $prospek->nama_agen }}</strong> ({{ $prospek->kategori->nama_kategori ?? '-' }}) &middot; {{ $prospek->tanggal_prospek->format('d/m/Y') }}</div>
        <div class="small text-muted">Ditolak admin.
            @if ($prospek->verifikasi?->catatan) Catatan admin: {{ $prospek->verifikasi->catatan }} @endif
        </div>
    </div>

    <form method="POST" action="{{ route('banding.store', $prospek->id_prospek) }}">
        @csrf
        <label class="form-label small">Alasan banding</label>
        <textarea name="alasan" rows="4" maxlength="500" class="form-control rounded-4 @error('alasan') is-invalid @enderror">{{ old('alasan') }}</textarea>
        @error('alasan') <div class="invalid-feedback">{{ $message }}</div> @enderror

        <div class="text-end mt-3">
            <a href="{{ route('history.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
            <button type="submit" class="btn btn-warning text-white rounded-pill px-4 fw-semibold">Kirim banding</button>
        </div>
    </form>
</div>
@endsection
