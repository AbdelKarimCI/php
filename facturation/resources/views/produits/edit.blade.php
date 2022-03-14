@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="h3 mb-4">Modifier {{ $produit->designation }}</h1>
    @include('partials.flash')
    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('produits.update', $produit) }}">
                @include('produits.partials.form')
            </form>
        </div>
    </div>
</div>
@endsection
