<?php

namespace App\Http\Controllers\Desktop\Api;

use App\Http\Controllers\Api\FactureController as BaseFactureController;

class FactureController extends BaseFactureController
{
    protected function routePrefix(): string
    {
        return 'desktop.api.';
    }
}
