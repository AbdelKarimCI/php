<?php

namespace App\Http\Resources;

class ProduitResource extends NormalizedJsonResource
{
    public function toArray($request): array
    {
        return $this->withCaseVariants([
            'id' => $this->id,
            'reference' => $this->reference,
            'designation' => $this->designation,
            'prix_unitaire' => (float) $this->prix_unitaire,
            'links' => [
                'self' => route('api.produits.show', $this->resource),
            ],
        ]);
    }
}
