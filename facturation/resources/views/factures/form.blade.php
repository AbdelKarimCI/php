@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">{{ $facture->exists ? 'Modifier la facture ' . $facture->numero : 'Nouvelle facture' }}</h1>
        <a href="{{ route('factures.index') }}" class="btn btn-outline-secondary">Retour</a>
    </div>

    @include('partials.flash')

    <div class="card shadow-sm">
        <div class="card-body">
            <facture-form
                submit-url="{{ $facture->exists ? route('factures.update', $facture) : route('factures.store') }}"
                method="{{ $facture->exists ? 'PUT' : 'POST' }}"
                csrf-token="{{ csrf_token() }}"
                :initial='@json($formData)'
            ></facture-form>
        </div>
    </div>
</div>
@endsection
