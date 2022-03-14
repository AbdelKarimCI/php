<?php

namespace App\Http\Resources;

use App\Enums\FactureStatus;

class FactureResource extends NormalizedJsonResource
{
    public function toArray($request): array
    {
        return $this->withCaseVariants([
            'id' => $this->id,
            'numero' => $this->numero,
            'date_emission' => optional($this->date_emission)->toDateString(),
            'client_id' => $this->client_id,
            'client' => ClientResource::make($this->whenLoaded('client')),
            'etat' => $this->etat instanceof FactureStatus ? $this->etat->value : $this->etat,
            'etat_label' => $this->etat instanceof FactureStatus ? $this->etat->label() : null,
            'etat_color' => $this->etat instanceof FactureStatus ? $this->etat->color() : null,
            'date_paiement' => optional($this->date_paiement)->toDateString(),
            'total_ht' => (float) $this->total_ht,
            'details' => DetailFactureResource::collection($this->whenLoaded('details')),
            'links' => [
                'self' => route('api.factures.show', $this->resource),
            ],
        ]);
    }
}
