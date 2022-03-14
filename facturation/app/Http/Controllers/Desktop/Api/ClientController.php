<?php

namespace App\Http\Controllers\Desktop\Api;

use App\Http\Controllers\Api\ClientController as BaseClientController;

class ClientController extends BaseClientController
{
    protected function routePrefix(): string
    {
        return 'desktop.api.';
    }
}
