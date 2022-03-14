@extends('layouts.app')

@push('scripts')
    <script src="{{ asset('js/desktop.js') }}" defer></script>
@endpush

@section('content')
<div class="container" id="desktop-app" data-config='@json([
    "csrf" => csrf_token(),
    "endpoints" => [
        "clients" => route('desktop.api.clients.index'),
        "produits" => route('desktop.api.produits.index'),
        "factures" => route('desktop.api.factures.index'),
        "details" => route('desktop.api.factures.details.index', ['facture' => '__NUMERO__']),
    ],
])'></div>
@endsection
