@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h1 class="h3 mb-0">Factures disponibles</h1>
                <span class="badge bg-secondary">{{ $factures->count() }} entrées</span>
            </div>

            <div class="card shadow-sm">
                <div class="card-header">Dernières factures</div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Numéro</th>
                                    <th>Date</th>
                                    <th>Client</th>
                                    <th>Statut</th>
                                    <th class="text-end">Total HT</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($factures as $facture)
                                    <tr>
                                        <td class="fw-semibold">{{ $facture['numero'] }}</td>
                                        <td>{{ $facture['date_emission'] }}</td>
                                        <td>{{ $facture['client'] }}</td>
                                        <td>{{ $facture['statut'] }}</td>
                                        <td class="text-end">{{ number_format($facture['total_ht'], 2, ',', ' ') }} €</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4">Aucune facture disponible.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
