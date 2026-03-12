<?php

declare(strict_types=1);

namespace Modules\Transportation\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class RecalculateRouteMetricsJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(public readonly int $shipmentId)
    {
    }

    public function handle(): void
    {
        Log::info('Route metrics recalculation queued', ['shipment_id' => $this->shipmentId]);
    }
}
