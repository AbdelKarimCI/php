@extends('app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h1>Factures</h1>
            <form method="GET" action="{{ route('factures.index') }}" style="margin-bottom: 15px;">
                <button type="submit" class="btn btn-primary">Actualiser</button>
            </form>
            <div class="panel panel-default">
                <div class="panel-heading">Liste des factures</div>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Numero</th>
                            <th>Date</th>
                            <th>Client</th>
                            <th>Total HT</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($factures as $facture)
                            <tr>
                                <td>{{ $facture['numero'] }}</td>
                                <td>{{ $facture['date_emission'] }}</td>
                                <td>{{ $facture['client'] }}</td>
                                <td>{{ number_format($facture['total_ht'], 2, '.', ' ') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">Aucune facture disponible.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
