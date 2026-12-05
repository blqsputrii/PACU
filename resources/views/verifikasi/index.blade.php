@extends('layouts.app')

@section('title', 'Verifikasi Progress')

@section('content')
<div class="py-3">
    <h2 class="fw-bold text-pacu-orange text-center mb-3">History Progress</h2>

    <div class="d-flex justify-content-center gap-2 mb-3">
        <a href="{{ route('verifikasi.index') }}" class="btn btn-sm rounded-pill {{ request('status') ? 'btn-outline-warning' : 'btn-warning text-white' }}">Semua</a>
        @foreach (['Pending', 'Approved', 'Rejected'] as $s)
            <a href="{{ route('verifikasi.index', ['status' => $s]) }}" class="btn btn-sm rounded-pill {{ request('status') === $s ? 'btn-warning text-white' : 'btn-outline-warning' }}">{{ $s }}</a>
        @endforeach
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr class="border-bottom">
                    <th>Tanggal</th>
                    <th>Pegawai</th>
                    <th>Kategori Agen</th>
                    <th>Domisili</th>
                    <th>Nama Agen</th>
                    <th>No Telepon Agen</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($prospects as $p)
                    @php $status = $p->verifikasi->status ?? 'Pending'; @endphp
                    <tr>
                        <td>{{ $p->tanggal_prospek->format('Y-m-d') }}</td>
                        <td>{{ $p->pegawai->nama ?? '-' }}</td>
                        <td>{{ $p->kategori->nama_kategori ?? '-' }}</td>
                        <td>{{ $p->domisili }}</td>
                        <td>{{ $p->nama_agen }}</td>
                        <td>{{ $p->no_telp_agen }}</td>
                        <td>
                            <span class="badge rounded-pill {{ $status === 'Approved' ? 'bg-success' : ($status === 'Rejected' ? 'bg-danger' : 'bg-warning text-dark') }}">{{ $status }}</span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('verifikasi.show', $p->id_prospek) }}" class="btn btn-sm btn-outline-warning rounded-pill px-3 fw-semibold">
                                {{ $status === 'Pending' ? 'Verify' : 'Detail' }}
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">Belum Ada Progress</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $prospects->links() }}
</div>
@endsection
