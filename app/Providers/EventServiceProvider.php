<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Modules\Transportation\Events\ShipmentCreated;
use Modules\Transportation\Listeners\NotifyShipmentCreated;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        ShipmentCreated::class => [
            NotifyShipmentCreated::class,
        ],
    ];
}
