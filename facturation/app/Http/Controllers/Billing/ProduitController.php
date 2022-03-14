<?php

namespace App\Http\Controllers\Billing;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProduitRequest;
use App\Http\Requests\UpdateProduitRequest;
use App\Models\Produit;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProduitController extends Controller
{
    public function index(Request $request): View
    {
        $produits = Produit::query()
            ->when($request->string('search')->toString(), function ($query, $search) {
                $query->where(function ($inner) use ($search) {
                    $inner->where('designation', 'like', "%{$search}%")
                        ->orWhere('reference', 'like', "%{$search}%");
                });
            })
            ->orderBy('reference')
            ->paginate(10)
            ->withQueryString();

        return view('produits.index', compact('produits'));
    }

    public function create(): View\n    {\n        return view('produits.create', ['produit' => new Produit()]);\n    }

    public function store(StoreProduitRequest $request): RedirectResponse
    {
        $produit = Produit::create($request->validated());

        return redirect()
            ->route('produits.edit', $produit)
            ->with('status', 'Produit créé avec succès.');
    }

    public function edit(Produit $produit): View
    {
        return view('produits.edit', compact('produit'));
    }

    public function update(UpdateProduitRequest $request, Produit $produit): RedirectResponse
    {
        $produit->update($request->validated());

        return redirect()
            ->route('produits.edit', $produit)
            ->with('status', 'Produit mis à jour.');
    }

    public function destroy(Produit $produit): RedirectResponse
    {
        if ($produit->details()->exists()) {
            return redirect()
                ->route('produits.index')
                ->with('error', 'Impossible de supprimer un produit utilisé dans une facture.');
        }

        $produit->delete();

        return redirect()
            ->route('produits.index')
            ->with('status', 'Produit supprimé.');
    }
}

