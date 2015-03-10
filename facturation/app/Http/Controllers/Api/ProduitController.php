<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Produit;
use App\Services\DtoMapper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProduitController extends Controller
{
    public function index()
    {
        $produits = Produit::orderBy('designation')->get();

        $payload = $produits->map(function (Produit $produit) {
            return DtoMapper::produitToDto($produit);
        })->values();

        return response()->json($payload, 200);
    }

    public function show($reference)
    {
        if (empty($reference)) {
            return $this->badRequest("Reference requise.");
        }

        $produit = $this->findByReference($reference);
        if (!$produit) {
            return $this->notFound("Produit introuvable.");
        }

        return response()->json(DtoMapper::produitToDto($produit), 200);
    }

    public function store(Request $request)
    {
        $data = DtoMapper::produitFromPayload($this->payload($request));

        $validator = Validator::make($data, [
            'reference' => 'required|max:50|unique:produits,reference',
            'designation' => 'required|max:100',
            'prix_unitaire' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return $this->badRequest($validator->errors()->first());
        }

        $produit = Produit::create($data);

        return response()
            ->json(DtoMapper::produitToDto($produit), 201)
            ->header('Location', url('api/produits/' . $produit->reference));
    }

    public function update(Request $request, $reference)
    {
        $data = DtoMapper::produitFromPayload($this->payload($request));

        if (!empty($data['reference']) && !empty($reference) && strcasecmp($data['reference'], $reference) !== 0) {
            return $this->badRequest("La reference de l'URL ne correspond pas au corps de la requete.");
        }

        $data['reference'] = empty($reference)
            ? $data['reference']
            : $reference;

        if (empty($data['reference'])) {
            return $this->badRequest("Reference requise.");
        }

        $produit = $this->findByReference($data['reference']);
        if (!$produit) {
            return $this->notFound("Produit introuvable.");
        }

        $validator = Validator::make($data, [
            'reference' => 'required|max:50|unique:produits,reference,' . $produit->id,
            'designation' => 'required|max:100',
            'prix_unitaire' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return $this->badRequest($validator->errors()->first());
        }

        $produit->fill([
            'reference' => $data['reference'],
            'designation' => $data['designation'],
            'prix_unitaire' => $data['prix_unitaire'],
        ]);
        $produit->save();

        return response()->json(DtoMapper::produitToDto($produit), 200);
    }

    public function destroy($reference)
    {
        if (empty($reference)) {
            return $this->badRequest("Reference requise.");
        }

        $produit = $this->findByReference($reference);
        if ($produit) {
            $produit->delete();
        }

        return response()->json(null, 204);
    }

    protected function payload(Request $request)
    {
        $content = $request->json()->all();

        if (empty($content)) {
            $content = $request->all();
        }

        return $content;
    }

    protected function findByReference($reference)
    {
        return Produit::where('reference', $reference)->first();
    }

    protected function badRequest($message)
    {
        return response()->json(['message' => $message], 400);
    }

    protected function notFound($message)
    {
        return response()->json(['message' => $message], 404);
    }
}
