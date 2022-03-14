<?php

namespace App\Http\Requests;

use App\Models\Produit;
use Illuminate\Validation\Rule;

class UpdateProduitRequest extends BillingFormRequest
{
    public function rules(): array
    {
        /** @var Produit|null $produit */
        $produit = $this->route('produit');

        return [
            'reference' => [
                'required',
                'string',
                'max:50',
                'alpha_dash',
                Rule::unique('produits', 'reference')->ignore($produit?->id),
            ],
            'designation' => ['required', 'string', 'max:100'],
            'prix_unitaire' => ['required', 'numeric', 'min:0'],
        ];
    }
}
