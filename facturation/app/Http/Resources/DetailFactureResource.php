<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class DetailFactureResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array<string, mixed>
     */
    public function toArray($request)
    {
        return [
            'Produit' => [
                'Reference' => $this->produit_reference,
                'Designation' => $this->designation,
                'PrixUnitaire' => (float) $this->prix_unitaire,
            ],
            'Quantite' => (int) $this->quantite,
            'PrixUnitaire' => (float) $this->prix_unitaire,
            'TotalLigne' => (float) $this->total_ligne,
        ];
    }
}
