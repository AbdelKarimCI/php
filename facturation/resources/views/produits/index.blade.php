@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Produits</h1>
        <a href="{{ route('produits.create') }}" class="btn btn-primary">Nouveau produit</a>
    </div>

    @include('partials.flash')

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="GET" action="{{ route('produits.index') }}" class="row g-2 mb-3">
                <div class="col-md-6">
                    <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Rechercher un produit">
                </div>
                <div class="col-md-2">
                    <button class="btn btn-outline-secondary w-100" type="submit">Filtrer</button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th>Référence</th>
                            <th>Désignation</th>
                            <th class="text-end">Prix unitaire (€)</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($produits as $produit)
                            <tr>
                                <td class="fw-semibold">{{ $produit->reference }}</td>
                                <td>{{ $produit->designation }}</td>
                                <td class="text-end">{{ number_format($produit->prix_unitaire, 2, ',', ' ') }}</td>
                                <td class="text-end">
                                    <a href="{{ route('produits.edit', $produit) }}" class="btn btn-sm btn-outline-primary">Modifier</a>
                                    <form action="{{ route('produits.destroy', $produit) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer ce produit ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4">Aucun produit trouvé.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $produits->links() }}
        </div>
    </div>
</div>
@endsection
