<?php

namespace App\Http\Requests;

use App\Services\DtoMapper;
use Illuminate\Foundation\Http\FormRequest;

abstract class BillingFormRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $normalized = DtoMapper::normalizePayload($this->all());

        if (! empty($normalized)) {
            $this->replace($normalized);
        }
    }

    public function authorize(): bool
    {
        return true;
    }
}
