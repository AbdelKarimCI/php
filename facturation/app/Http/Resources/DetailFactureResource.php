<?php

namespace App\Http\Resources;

class DetailFactureResource extends NormalizedJsonResource
{
    public function toArray($request): array
    {
        return $this->withCaseVariants([
            'id' => $this->id,
            'facture_numero' => $this->facture?->numero,
            'produit_reference' => $this->produit_reference,
            'designation' => $this->designation,
            'prix_unitaire' => (float) $this->prix_unitaire,
            'quantite' => (int) $this->quantite,
            'total_ligne' => (float) $this->total_ligne,
            'links' => [
                'self' => route('api.factures.details.show', [$this->facture?->numero ?? $this->facture_id, $this->resource]),
            ],
        ]);
    }
}
