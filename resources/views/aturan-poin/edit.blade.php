@extends('layouts.app')

@section('title', 'Ubah Aturan Poin')

@section('content')
<div class="py-3">
    <h2 class="fw-bold text-pacu-orange mb-4">Ubah Aturan Poin</h2>
    @include('aturan-poin._form', ['action' => route('aturan-poin.update', $aturan->id_aturan)])
</div>
@endsection
