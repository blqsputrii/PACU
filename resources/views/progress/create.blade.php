@extends('layouts.app')

@section('title', 'Input Progress')

@section('content')
<div class="py-3">
    <h2 class="fw-bold text-pacu-orange text-center mb-4">Input Your<br>Progress Here!</h2>

    <form method="POST" action="{{ route('progress.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label small">Tanggal</label>
                <input type="date" name="tanggal_prospek" value="{{ old('tanggal_prospek', date('Y-m-d')) }}"
                    class="form-control rounded-pill @error('tanggal_prospek') is-invalid @enderror">
                @error('tanggal_prospek') <div class="invalid-feedback ps-3">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label small">Kategori Agen</label>
                <select name="id_kategori" class="form-select rounded-pill @error('id_kategori') is-invalid @enderror">
                    <option value="">Pilih kategori</option>
                    @foreach ($kategori as $k)
                        <option value="{{ $k->id_kategori }}" {{ old('id_kategori') == $k->id_kategori ? 'selected' : '' }}>
                            {{ $k->nama_kategori }}
                        </option>
                    @endforeach
                </select>
                @error('id_kategori') <div class="invalid-feedback ps-3">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label small">Domisili</label>
                <input type="text" name="domisili" value="{{ old('domisili') }}" placeholder="Ex: Tuban"
                    class="form-control rounded-pill @error('domisili') is-invalid @enderror">
                @error('domisili') <div class="invalid-feedback ps-3">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label small">Nama Agen</label>
                <input type="text" name="nama_agen" value="{{ old('nama_agen') }}" placeholder="Name"
                    class="form-control rounded-pill @error('nama_agen') is-invalid @enderror">
                @error('nama_agen') <div class="invalid-feedback ps-3">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label small">No Telepon Agen</label>
                <input type="text" name="no_telp_agen" value="{{ old('no_telp_agen') }}" placeholder="6200000000000"
                    class="form-control rounded-pill @error('no_telp_agen') is-invalid @enderror">
                @error('no_telp_agen') <div class="invalid-feedback ps-3">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label small">No Telepon Kantor</label>
                <input type="text" name="no_telp_kantor" value="{{ old('no_telp_kantor') }}" placeholder="6200000000000"
                    class="form-control rounded-pill @error('no_telp_kantor') is-invalid @enderror">
                @error('no_telp_kantor') <div class="invalid-feedback ps-3">{{ $message }}</div> @enderror
            </div>

            <div class="col-12">
                <label class="form-label small d-block">Poin</label>
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="form-check border rounded-pill px-5 py-2">
                            <input class="form-check-input" type="checkbox" name="is_merespon" value="1" id="is_merespon" {{ old('is_merespon') ? 'checked' : '' }}>
                            <label class="form-check-label small" for="is_merespon">Agen Merespon</label>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-check border rounded-pill px-5 py-2">
                            <input class="form-check-input" type="checkbox" name="is_survey" value="1" id="is_survey" {{ old('is_survey') ? 'checked' : '' }}>
                            <label class="form-check-label small" for="is_survey">Agen Survey</label>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-check border rounded-pill px-5 py-2">
                            <input class="form-check-input" type="checkbox" name="is_deal" value="1" id="is_deal" {{ old('is_deal') ? 'checked' : '' }}>
                            <label class="form-check-label small" for="is_deal">Agen Deal</label>
                        </div>
                    </div>
                </div>
                @error('is_merespon') <div class="text-danger small ps-3 mt-1">{{ $message }}</div> @enderror
            </div>

            <div class="col-12">
                <label class="form-label small">Upload Bukti (jpg/png, maks. 2 MB)</label>
                <input type="file" name="bukti" accept=".jpg,.jpeg,.png"
                    class="form-control @error('bukti') is-invalid @enderror">
                @error('bukti') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12 text-end">
                <button type="submit" class="btn btn-warning text-white rounded-pill px-5 fw-semibold">Simpan</button>
            </div>
        </div>
    </form>
</div>
@endsection
