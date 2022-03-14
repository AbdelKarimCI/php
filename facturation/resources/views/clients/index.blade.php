@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Clients</h1>
        <div>
            <a href="{{ route('clients.create') }}" class="btn btn-primary">Nouveau client</a>
        </div>
    </div>

    @include('partials.flash')

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="GET" action="{{ route('clients.index') }}" class="row g-2 mb-3">
                <div class="col-md-6">
                    <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Rechercher un client">
                </div>
                <div class="col-md-2">
                    <button class="btn btn-outline-secondary w-100" type="submit">Filtrer</button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th>Identifiant</th>
                            <th>Nom</th>
                            <th>Email</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($clients as $client)
                            <tr>
                                <td class="fw-semibold">{{ $client->identifiant }}</td>
                                <td>{{ $client->nom }}</td>
                                <td>{{ $client->email }}</td>
                                <td class="text-end">
                                    <a href="{{ route('clients.edit', $client) }}" class="btn btn-sm btn-outline-primary">Modifier</a>
                                    <form action="{{ route('clients.destroy', $client) }}" method="POST" class="d-inline" onsubmit="return confirm('Confirmer la suppression ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4">Aucun client trouvé.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $clients->links() }}
        </div>
    </div>
</div>
@endsection
