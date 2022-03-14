<?php

namespace App\Http\Requests;

use App\Enums\FactureStatus;
use App\Models\Client;
use App\Models\Facture;
use App\Models\Produit;
use Illuminate\Validation\Rule;

class UpdateFactureRequest extends BillingFormRequest
{
    public function rules(): array
    {
        /** @var Facture|null $facture */
        $facture = $this->route('facture');

        return [
            'numero' => [
                'required',
                'string',
                'max:50',
                'alpha_dash',
                Rule::unique('factures', 'numero')->ignore($facture?->id),
            ],
            'date_emission' => ['required', 'date'],
            'client_id' => ['required', 'exists:clients,id'],
            'etat' => [Rule::enum(FactureStatus::class)],
            'date_paiement' => ['nullable', 'date'],
            'details' => ['required', 'array', 'min:1'],
            'details.*.produit_reference' => ['required', 'exists:produits,reference'],
            'details.*.designation' => ['nullable', 'string', 'max:100'],
            'details.*.prix_unitaire' => ['required', 'numeric', 'min:0'],
            'details.*.quantite' => ['required', 'integer', 'min:1'],
        ];
    }

    protected function prepareForValidation(): void
    {
        parent::prepareForValidation();

        if ($identifiant = $this->input('client_identifiant')) {
            $client = Client::where('identifiant', $identifiant)->first();
            if ($client) {
                $this->merge(['client_id' => $client->id]);
            }
        }
    }

    public function sanitizedDetails(): array
    {
        $details = $this->input('details', []);

        return collect($details)->map(function (array $detail) {
            $produit = Produit::where('reference', $detail['produit_reference'])->first();

            $designation = $detail['designation'] ?? $produit?->designation;
            $prix = (float) $detail['prix_unitaire'];
            $quantite = (int) $detail['quantite'];

            return [
                'produit_reference' => $detail['produit_reference'],
                'designation' => $designation,
                'prix_unitaire' => $prix,
                'quantite' => $quantite,
                'total_ligne' => round($prix * $quantite, 2),
                'produit_id' => $produit?->id,
            ];
        })->all();
    }
}
