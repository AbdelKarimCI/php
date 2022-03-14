<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProduitRequest;
use App\Http\Requests\UpdateProduitRequest;
use App\Http\Resources\ProduitResource;
use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class ProduitController extends Controller
{
    protected function routePrefix(): string
    {
        return 'api.';
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        $produits = Produit::query()
            ->when($request->string('search')->toString(), function ($query, $search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('designation', 'like', "%{$search}%")
                        ->orWhere('reference', 'like', "%{$search}%");
                });
            })
            ->orderBy('reference')
            ->paginate($request->integer('per_page', 15))
            ->withQueryString();

        return ProduitResource::collection($produits);
    }

    public function store(StoreProduitRequest $request): Response
    {
        $produit = Produit::create($request->validated());

        return ProduitResource::make($produit)
            ->response()
            ->setStatusCode(201)
            ->header('Location', route($this->routePrefix() . 'produits.show', $produit));
    }

    public function show(Produit $produit): ProduitResource
    {
        return ProduitResource::make($produit);
    }

    public function update(UpdateProduitRequest $request, Produit $produit): ProduitResource
    {
        $produit->update($request->validated());

        return ProduitResource::make($produit);
    }

    public function destroy(Produit $produit): Response
    {
        $produit->delete();

        return response()->noContent();
    }
}
