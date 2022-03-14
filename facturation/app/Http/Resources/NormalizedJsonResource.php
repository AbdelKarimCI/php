<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;

abstract class NormalizedJsonResource extends JsonResource
{
    protected function withCaseVariants(array $data): array
    {
        $augmented = [];

        foreach ($data as $key => $value) {
            if (! is_string($key)) {
                $augmented[$key] = $value;
                continue;
            }

            $augmented[$key] = $value;

            $pascal = Str::of($key)->camel()->ucfirst();

            if (! array_key_exists($pascal, $augmented)) {
                $augmented[$pascal] = $value;
            }
        }

        return $augmented;
    }
}
