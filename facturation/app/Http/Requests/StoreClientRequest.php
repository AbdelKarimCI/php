<?php

namespace App\Http\Requests;

class StoreClientRequest extends BillingFormRequest
{
    public function rules(): array
    {
        return [
            'identifiant' => ['required', 'string', 'max:50', 'alpha_dash', 'unique:clients,identifiant'],
            'nom' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:100'],
        ];
    }
}
