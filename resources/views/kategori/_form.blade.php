<form method="POST" action="{{ $action }}">
    @csrf
    @if (isset($kategori)) @method('PUT') @endif

    <label class="form-label small">Nama kategori</label>
    <input type="text" name="nama_kategori" value="{{ old('nama_kategori', $kategori->nama_kategori ?? '') }}" maxlength="100"
           class="form-control rounded-pill @error('nama_kategori') is-invalid @enderror">
    @error('nama_kategori') <div class="invalid-feedback">{{ $message }}</div> @enderror

    <div class="text-end mt-3">
        <a href="{{ route('kategori.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
        <button type="submit" class="btn btn-warning text-white rounded-pill px-4 fw-semibold">Simpan</button>
    </div>
</form>
