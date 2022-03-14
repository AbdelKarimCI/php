<?php

namespace App\Http\Controllers\Desktop\Api;

use App\Http\Controllers\Api\DetailFactureController as BaseDetailController;

class DetailFactureController extends BaseDetailController
{
    protected function routePrefix(): string
    {
        return 'desktop.api.';
    }
}
