@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="h3 mb-4">Nouveau produit</h1>
    @include('partials.flash')
    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('produits.store') }}">
                @include('produits.partials.form', ['produit' => $produit ?? null])
            </form>
        </div>
    </div>
</div>
@endsection
