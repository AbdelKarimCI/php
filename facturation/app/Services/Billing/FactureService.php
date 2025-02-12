<?php

namespace App\Services\Billing;

use App\Enums\FactureStatus;
use App\Models\Facture;
use App\Models\Produit;
use App\ValueObjects\Money;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class FactureService
{
    public function create(array $data): Facture
    {
        return DB::transaction(function () use ($data) {
            [$payload, $details] = $this->splitPayload($data);

            if (($payload['etat'] ?? null) === FactureStatus::Paid->value && empty($payload['date_paiement'])) {
                $payload['date_paiement'] = Carbon::now();
            }

            $facture = Facture::create($payload + ['total_ht' => 0]);

            $this->storeDetails($facture, $details);
            $facture->recalculateTotal();

            return $facture->fresh(['client', 'details']);
        });
    }

    public function update(Facture $facture, array $data): Facture
    {
        return DB::transaction(function () use ($facture, $data) {
            [$payload, $details] = $this->splitPayload($data);

            if (($payload['etat'] ?? $facture->etat?->value) === FactureStatus::Paid->value && empty($payload['date_paiement'])) {
                $payload['date_paiement'] = Carbon::now();
            }

            $facture->update($payload);

            $this->storeDetails($facture, $details);
            $facture->recalculateTotal();

            return $facture->fresh(['client', 'details']);
        });
    }

    public function normalizeDetails(array $details): array
    {
        return Collection::make($details)
            ->map(function (array $detail) {
                $reference = $detail['produit_reference'] ?? $detail['reference'] ?? null;
                $produit = $reference ? Produit::where('reference', $reference)->first() : null;

                $prix = (float) ($detail['prix_unitaire'] ?? $produit?->prix_unitaire ?? 0);
                $quantite = (int) ($detail['quantite'] ?? 1);

                $lineTotal = new Money($prix * $quantite);

                return [
                    'produit_reference' => $reference ?? $produit?->reference,
                    'designation' => $detail['designation'] ?? $produit?->designation,
                    'prix_unitaire' => $prix,
                    'quantite' => $quantite,
                    'total_ligne' => $lineTotal->value(),
                    'produit_id' => $detail['produit_id'] ?? $produit?->id,
                ];
            })
            ->filter(fn (array $detail) => ! empty($detail['produit_reference']))
            ->values()
            ->all();
    }

    protected function splitPayload(array $data): array
    {
        return [Arr::except($data, ['details']), $data['details'] ?? []];
    }

    protected function storeDetails(Facture $facture, array $details): void
    {
        $normalized = $this->normalizeDetails($details);

        $facture->details()->delete();

        $facture->details()->createMany(array_map(
            fn (array $detail) => Arr::only($detail, ['produit_reference', 'designation', 'prix_unitaire', 'quantite', 'total_ligne']),
            $normalized
        ));

        $created = $facture->details()->get();

        foreach ($created as $detail) {
            $matching = Collection::make($normalized)->firstWhere('produit_reference', $detail->produit_reference);
            if ($matching && ! empty($matching['produit_id'])) {
                $detail->produit()->associate($matching['produit_id']);
                $detail->save();
            }
        }
    }
}
