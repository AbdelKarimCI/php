<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProduitResource extends JsonResource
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
            'Reference' => $this->reference,
            'Designation' => $this->designation,
            'PrixUnitaire' => (float) $this->prix_unitaire,
        ];
    }
}
