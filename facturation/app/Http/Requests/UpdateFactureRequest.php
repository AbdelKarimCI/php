<?php

namespace App\Http\Requests;

use App\Enums\FactureStatus;
use App\Models\Client;
use App\Models\Facture;
use App\Services\Billing\FactureService;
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
        return app(FactureService::class)->normalizeDetails($this->input('details', []));
    }
}
