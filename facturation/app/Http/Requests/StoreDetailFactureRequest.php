<?php

namespace App\Http\Requests;

class StoreDetailFactureRequest extends BillingFormRequest
{
    public function rules(): array
    {
        return [
            'produit_reference' => ['required', 'exists:produits,reference'],
            'designation' => ['nullable', 'string', 'max:100'],
            'prix_unitaire' => ['required', 'numeric', 'min:0'],
            'quantite' => ['required', 'integer', 'min:1'],
        ];
    }
}
