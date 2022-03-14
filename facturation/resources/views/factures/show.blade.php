@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">Facture {{ $facture->numero }}</h1>
            <p class="text-muted mb-0">Émise le {{ $facture->date_emission?->format('d/m/Y') }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('factures.edit', $facture) }}" class="btn btn-outline-primary">Modifier</a>
            <a href="{{ route('factures.index') }}" class="btn btn-outline-secondary">Retour</a>
        </div>
    </div>

    @include('partials.flash')

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title">Client</h5>
                    <p class="mb-1 fw-semibold">{{ $facture->client?->nom }}</p>
                    <p class="mb-0 text-muted">{{ $facture->client?->email }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title">Statut</h5>
                    <p class="mb-1">
                        <span class="badge bg-{{ $facture->etat?->color() ?? 'secondary' }}">
                            {{ $facture->etat?->label() ?? 'N/A' }}
                        </span>
                    </p>
                    <p class="mb-0 text-muted">
                        @if($facture->etat === \App\Enums\FactureStatus::Paid)
                            Payée le {{ $facture->date_paiement?->format('d/m/Y') ?? '—' }}
                        @else
                            En attente de paiement
                        @endif
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title">Total</h5>
                    <p class="display-6">{{ number_format($facture->total_ht, 2, ',', ' ') }} €</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm mt-4">
        <div class="card-header">Détails</div>
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>Référence</th>
                        <th>Désignation</th>
                        <th class="text-end">Quantité</th>
                        <th class="text-end">Prix unitaire</th>
                        <th class="text-end">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($facture->details as $detail)
                        <tr>
                            <td>{{ $detail->produit_reference }}</td>
                            <td>{{ $detail->designation }}</td>
                            <td class="text-end">{{ $detail->quantite }}</td>
                            <td class="text-end">{{ number_format($detail->prix_unitaire, 2, ',', ' ') }} €</td>
                            <td class="text-end">{{ number_format($detail->total_ligne, 2, ',', ' ') }} €</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
