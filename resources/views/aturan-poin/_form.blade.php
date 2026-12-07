@php $a = $aturan ?? null; @endphp
<form method="POST" action="{{ $action }}">
    @csrf
    @if ($a) @method('PUT') @endif

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label small">Jenis aktivitas</label>
            <select name="kunci_aktivitas" class="form-select rounded-pill @error('kunci_aktivitas') is-invalid @enderror">
                <option value="">-- Pilih --</option>
                @foreach (['merespon' => 'Agen Merespon', 'survey' => 'Agen Survey', 'deal' => 'Agen Deal'] as $kunci => $nama)
                    <option value="{{ $kunci }}" @selected(old('kunci_aktivitas', $a->kunci_aktivitas ?? '') === $kunci)>{{ $nama }}</option>
                @endforeach
            </select>
            @error('kunci_aktivitas') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-6">
            <label class="form-label small">Nama aturan</label>
            <input type="text" name="label_aktivitas" value="{{ old('label_aktivitas', $a->label_aktivitas ?? '') }}" maxlength="100"
                   class="form-control rounded-pill @error('label_aktivitas') is-invalid @enderror">
            @error('label_aktivitas') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-6">
            <label class="form-label small">Nilai poin</label>
            <input type="number" name="nilai_poin" min="0" value="{{ old('nilai_poin', $a->nilai_poin ?? '') }}"
                   class="form-control rounded-pill @error('nilai_poin') is-invalid @enderror">
            @error('nilai_poin') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-6">
            <label class="form-label small">Berlaku untuk kategori</label>
            <select name="id_kategori" class="form-select rounded-pill @error('id_kategori') is-invalid @enderror">
                <option value="">Semua kategori</option>
                @foreach ($kategori as $k)
                    <option value="{{ $k->id_kategori }}" @selected((string) old('id_kategori', $a->id_kategori ?? '') === (string) $k->id_kategori)>{{ $k->nama_kategori }}</option>
                @endforeach
            </select>
            @error('id_kategori') <div class="invalid-feedback">{{ $message }}</div> @enderror
            <div class="form-text">Aturan khusus kategori didahulukan dibanding aturan "Semua kategori".</div>
        </div>

        <div class="col-12 text-end">
            <a href="{{ route('aturan-poin.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
            <button type="submit" class="btn btn-warning text-white rounded-pill px-4 fw-semibold">Simpan</button>
        </div>
    </div>
</form>
