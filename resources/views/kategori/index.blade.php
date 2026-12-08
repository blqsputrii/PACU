@extends('layouts.app')

@section('title', 'Kategori Properti')

@section('content')
@php $admin = Auth::user()->id_role == 1; @endphp
<div class="py-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold text-pacu-orange mb-0">Kategori Properti</h2>
        @if ($admin)
            <a href="{{ route('kategori.create') }}" class="btn btn-warning text-white rounded-pill px-4 fw-semibold">
                <i class="bi bi-plus-lg"></i> Tambah
            </a>
        @endif
    </div>

    <form method="GET" action="{{ route('kategori.index') }}" class="d-flex gap-2 mb-4">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kategori..." class="form-control rounded-pill">
        <button type="submit" class="btn btn-warning text-white rounded-pill px-4">Cari</button>
    </form>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr class="border-bottom">
                    <th>Nama kategori</th>
                    <th class="text-end">Jumlah prospek</th>
                    @if ($admin) <th></th> @endif
                </tr>
            </thead>
            <tbody>
                @forelse ($kategori as $k)
                    <tr>
                        <td>{{ $k->nama_kategori }}</td>
                        <td class="text-end">{{ $k->prospek_count }}</td>
                        @if ($admin)
                            <td class="text-end">
                                <a href="{{ route('kategori.edit', $k->id_kategori) }}" class="btn btn-sm btn-outline-warning rounded-pill px-3">Ubah</a>
                                <form method="POST" action="{{ route('kategori.destroy', $k->id_kategori) }}" class="d-inline"
                                      onsubmit="return confirm('Hapus kategori ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">Hapus</button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr><td colspan="{{ $admin ? 3 : 2 }}" class="text-center text-muted py-4">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $kategori->links() }}
</div>
@endsection
