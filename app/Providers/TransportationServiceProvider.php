<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Transportation\Repositories\Contracts\ShipmentRepositoryInterface;
use Modules\Transportation\Repositories\Eloquent\ShipmentRepository;

class TransportationServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ShipmentRepositoryInterface::class, ShipmentRepository::class);
    }

    public function boot(): void
    {
        // Module bootstrapping hooks can be placed here.
    }
}
