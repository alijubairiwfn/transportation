<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Modules\Transportation\Models\Shipment;

class AdminDashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'totalShipments' => Shipment::query()->count(),
            'inTransitShipments' => Shipment::query()->where('status', 'in_transit')->count(),
            'deliveredShipments' => Shipment::query()->where('status', 'delivered')->count(),
        ]);
    }
}
