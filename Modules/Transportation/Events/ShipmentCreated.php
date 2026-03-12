<?php

declare(strict_types=1);

namespace Modules\Transportation\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Modules\Transportation\Models\Shipment;

class ShipmentCreated
{
    use Dispatchable;

    public function __construct(public readonly Shipment $shipment)
    {
    }
}
