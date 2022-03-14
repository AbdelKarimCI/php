@csrf
@if(isset($produit) && $produit->exists)
    @method('PUT')
@endif
<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label">Référence</label>
        <input type="text" name="reference" class="form-control" value="{{ old('reference', $produit->reference ?? '') }}" required>
        @error('reference')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-5">
        <label class="form-label">Désignation</label>
        <input type="text" name="designation" class="form-control" value="{{ old('designation', $produit->designation ?? '') }}" required>
        @error('designation')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-3">
        <label class="form-label">Prix unitaire (€)</label>
        <input type="number" step="0.01" min="0" name="prix_unitaire" class="form-control" value="{{ old('prix_unitaire', $produit->prix_unitaire ?? '') }}" required>
        @error('prix_unitaire')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>
</div>
<div class="mt-4">
    <button type="submit" class="btn btn-primary">Enregistrer</button>
    <a href="{{ route('produits.index') }}" class="btn btn-outline-secondary">Annuler</a>
</div>
