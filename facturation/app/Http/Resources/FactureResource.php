<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class FactureResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array<string, mixed>
     */
    public function toArray($request)
    {
        $details = DetailFactureResource::collection($this->details);

        return [
            'Numero' => $this->numero,
            'DateEmission' => $this->date_emission
                ? $this->date_emission->toIso8601String()
                : null,
            'Client' => $this->client
                ? (new ClientResource($this->client))->toArray($request)
                : null,
            'Details' => $details->resolve($request),
            'TotalHT' => (float) $this->total_ht,
        ];
    }
}
