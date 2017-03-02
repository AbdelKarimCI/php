<?php namespace App\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider {

    protected $listen = [
        // Example::class => [],
    ];

    protected $subscribe = [
        //
    ];

    public function boot()
    {
        parent::boot();
    }

}
