@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Modifier {{ $client->nom }}</h1>
        <small class="text-muted">Créé le {{ $client->created_at?->format('d/m/Y') }}</small>
    </div>

    @include('partials.flash')

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('clients.update', $client) }}">
                @include('clients.partials.form')
            </form>
        </div>
    </div>
</div>
@endsection
