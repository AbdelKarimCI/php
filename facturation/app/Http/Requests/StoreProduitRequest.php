<?php

namespace App\Http\Requests;

class StoreProduitRequest extends BillingFormRequest
{
    public function rules(): array
    {
        return [
            'reference' => ['required', 'string', 'max:50', 'alpha_dash', 'unique:produits,reference'],
            'designation' => ['required', 'string', 'max:100'],
            'prix_unitaire' => ['required', 'numeric', 'min:0'],
        ];
    }
}
