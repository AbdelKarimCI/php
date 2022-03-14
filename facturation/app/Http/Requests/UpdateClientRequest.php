<?php

namespace App\Http\Requests;

use App\Models\Client;
use Illuminate\Validation\Rule;

class UpdateClientRequest extends BillingFormRequest
{
    public function rules(): array
    {
        /** @var Client|null $client */
        $client = $this->route('client');

        return [
            'identifiant' => [
                'required',
                'string',
                'max:50',
                'alpha_dash',
                Rule::unique('clients', 'identifiant')->ignore($client?->id),
            ],
            'nom' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:100'],
        ];
    }
}
