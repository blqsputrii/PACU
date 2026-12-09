@php $p = $pegawai ?? null; @endphp
<form method="POST" action="{{ $action }}">
    @csrf
    @if ($p) @method('PUT') @endif

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label small">Nama</label>
            <input type="text" name="nama" value="{{ old('nama', $p->nama ?? '') }}" maxlength="100"
                   class="form-control rounded-pill @error('nama') is-invalid @enderror">
            @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6">
            <label class="form-label small">Email</label>
            <input type="email" name="email" value="{{ old('email', $p->email ?? '') }}" maxlength="100"
                   class="form-control rounded-pill @error('email') is-invalid @enderror">
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6">
            <label class="form-label small">Password @if ($p)<span class="text-muted">(kosongkan bila tidak diganti)</span>@endif</label>
            <input type="password" name="password" class="form-control rounded-pill @error('password') is-invalid @enderror">
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6">
            <label class="form-label small">Konfirmasi password</label>
            <input type="password" name="password_confirmation" class="form-control rounded-pill">
        </div>
        <div class="col-12 text-end">
            <a href="{{ route('pegawai.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
            <button type="submit" class="btn btn-warning text-white rounded-pill px-4 fw-semibold">Simpan</button>
        </div>
    </div>
</form>
