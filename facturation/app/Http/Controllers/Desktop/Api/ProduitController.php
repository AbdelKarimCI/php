<?php

namespace App\Http\Controllers\Desktop\Api;

use App\Http\Controllers\Api\ProduitController as BaseProduitController;

class ProduitController extends BaseProduitController
{
    protected function routePrefix(): string
    {
        return 'desktop.api.';
    }
}
