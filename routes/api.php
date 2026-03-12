<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Modules\Transportation\Controllers\ShipmentController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function (): void {
    Route::apiResource('shipments', ShipmentController::class);
});
