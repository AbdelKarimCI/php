@csrf
@if(isset($client))
    @method('PUT')
@endif
<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label">Identifiant</label>
        <input type="text" name="identifiant" class="form-control" value="{{ old('identifiant', $client->identifiant ?? '') }}" required>
        @error('identifiant')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Nom</label>
        <input type="text" name="nom" class="form-control" value="{{ old('nom', $client->nom ?? '') }}" required>
        @error('nom')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email', $client->email ?? '') }}">
        @error('email')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>
</div>
<div class="mt-4">
    <button type="submit" class="btn btn-primary">Enregistrer</button>
    <a href="{{ route('clients.index') }}" class="btn btn-outline-secondary">Annuler</a>
</div>
