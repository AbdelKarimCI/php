@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h1 class="h3 mb-0">Factures</h1>
                <form method="GET" action="{{ route('factures.index') }}">
                    <button type="submit" class="btn btn-primary">
                        Actualiser
                    </button>
                </form>
            </div>

            <div class="card">
                <div class="card-header">Liste des factures</div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>Numero</th>
                                    <th>Date</th>
                                    <th>Client</th>
                                    <th>Total HT</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($factures as $facture)
                                    <tr>
                                        <td>{{ $facture['numero'] }}</td>
                                        <td>{{ $facture['date_emission'] }}</td>
                                        <td>{{ $facture['client'] }}</td>
                                        <td>{{ number_format($facture['total_ht'], 2, '.', ' ') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4">Aucune facture disponible.</td>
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
