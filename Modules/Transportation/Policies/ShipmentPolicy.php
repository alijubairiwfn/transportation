<?php

declare(strict_types=1);

namespace Modules\Transportation\Policies;

use App\Models\User;
use Modules\Transportation\Models\Shipment;

class ShipmentPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'dispatcher', 'viewer'], true);
    }

    public function view(User $user, Shipment $shipment): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'dispatcher'], true);
    }

    public function update(User $user, Shipment $shipment): bool
    {
        return in_array($user->role, ['admin', 'dispatcher'], true);
    }

    public function delete(User $user, Shipment $shipment): bool
    {
        return $user->role === 'admin';
    }
}
