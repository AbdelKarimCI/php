<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDetailFactureRequest;
use App\Http\Requests\UpdateDetailFactureRequest;
use App\Http\Resources\DetailFactureResource;
use App\Models\DetailFacture;
use App\Models\Facture;
use App\Models\Produit;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class DetailFactureController extends Controller
{
    protected function routePrefix(): string
    {
        return 'api.';
    }

    public function index(Facture $facture): AnonymousResourceCollection
    {
        return DetailFactureResource::collection(
            $facture->details()->orderBy('produit_reference')->get()
        );
    }

    public function store(StoreDetailFactureRequest $request, Facture $facture): Response
    {
        $detail = $this->persistDetail($facture, new DetailFacture(), $request->validated());

        $facture->recalculateTotal();

        return DetailFactureResource::make($detail)
            ->response()
            ->setStatusCode(201)
            ->header('Location', route($this->routePrefix() . 'factures.details.show', [$facture, $detail]));
    }

    public function show(Facture $facture, DetailFacture $detail): DetailFactureResource
    {
        $this->assertBelongsToFacture($detail, $facture);

        return DetailFactureResource::make($detail);
    }

    public function update(UpdateDetailFactureRequest $request, Facture $facture, DetailFacture $detail): DetailFactureResource
    {
        $this->assertBelongsToFacture($detail, $facture);

        $detail = $this->persistDetail($facture, $detail, $request->validated());

        $facture->recalculateTotal();

        return DetailFactureResource::make($detail);
    }

    public function destroy(Facture $facture, DetailFacture $detail): Response
    {
        $this->assertBelongsToFacture($detail, $facture);

        $detail->delete();
        $facture->recalculateTotal();

        return response()->noContent();
    }

    protected function persistDetail(Facture $facture, DetailFacture $detail, array $payload): DetailFacture
    {
        $produit = Produit::where('reference', $payload['produit_reference'])->first();

        $detail->fill([
            'produit_reference' => $payload['produit_reference'],
            'designation' => $payload['designation'] ?? $produit?->designation,
            'prix_unitaire' => $payload['prix_unitaire'],
            'quantite' => $payload['quantite'],
            'total_ligne' => round($payload['prix_unitaire'] * $payload['quantite'], 2),
        ]);

        $detail->facture()->associate($facture);
        $detail->produit()->associate($produit);
        $detail->save();

        return $detail->fresh();
    }

    protected function assertBelongsToFacture(DetailFacture $detail, Facture $facture): void
    {
        if ($detail->facture_id !== $facture->id) {
            abort(404, 'Detail introuvable pour cette facture.');
        }
    }
}
