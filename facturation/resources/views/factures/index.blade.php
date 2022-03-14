@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">Factures</h1>
            <p class="text-muted mb-0">Suivi des factures et de leur statut.</p>
        </div>
        <a href="{{ route('factures.create') }}" class="btn btn-primary">Nouvelle facture</a>
    </div>

    @include('partials.flash')

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <div class="fw-bold display-6">{{ $stats['total'] }}</div>
                    <div class="text-muted">Total</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center shadow-sm border-secondary">
                <div class="card-body">
                    <div class="fw-bold h3">{{ $stats['draft'] }}</div>
                    <div class="text-muted">Brouillons</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center shadow-sm border-info">
                <div class="card-body">
                    <div class="fw-bold h3">{{ $stats['sent'] }}</div>
                    <div class="text-muted">Envoyées</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center shadow-sm border-success">
                <div class="card-body">
                    <div class="fw-bold h3">{{ $stats['paid'] }}</div>
                    <div class="text-muted">Payées</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Numéro</th>
                            <th>Date</th>
                            <th>Client</th>
                            <th>Statut</th>
                            <th class="text-end">Total HT</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($factures as $facture)
                            <tr>
                                <td class="fw-semibold">{{ $facture->numero }}</td>
                                <td>{{ $facture->date_emission?->format('d/m/Y') }}</td>
                                <td>{{ $facture->client?->nom }}</td>
                                <td>
                                    <span class="badge bg-{{ $facture->etat?->color() ?? 'secondary' }}">
                                        {{ $facture->etat?->label() ?? 'N/A' }}
                                    </span>
                                </td>
                                <td class="text-end">{{ number_format($facture->total_ht, 2, ',', ' ') }} €</td>
                                <td class="text-end">
                                    <a href="{{ route('factures.show', $facture) }}" class="btn btn-sm btn-outline-primary">Voir</a>
                                    <a href="{{ route('factures.edit', $facture) }}" class="btn btn-sm btn-outline-secondary">Modifier</a>
                                    <form action="{{ route('factures.destroy', $facture) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cette facture ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">Aucune facture pour le moment.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $factures->links() }}
        </div>
    </div>
</div>
@endsection
