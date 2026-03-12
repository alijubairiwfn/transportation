<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Modules\Transportation\Models\Shipment;
use Modules\Transportation\Policies\ShipmentPolicy;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Shipment::class => ShipmentPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}
