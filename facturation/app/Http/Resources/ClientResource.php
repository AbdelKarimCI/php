<?php

namespace App\Http\Resources;

class ClientResource extends NormalizedJsonResource
{
    public function toArray($request): array
    {
        return $this->withCaseVariants([
            'id' => $this->id,
            'identifiant' => $this->identifiant,
            'nom' => $this->nom,
            'email' => $this->email,
            'created_at' => optional($this->created_at)->toIso8601String(),
            'updated_at' => optional($this->updated_at)->toIso8601String(),
            'links' => [
                'self' => route('api.clients.show', $this->resource),
            ],
        ]);
    }
}
