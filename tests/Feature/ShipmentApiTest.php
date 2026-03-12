<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Transportation\Models\Shipment;
use Tests\TestCase;

class ShipmentApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_list_shipments(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Shipment::factory()->count(3)->create();

        $response = $this->actingAs($admin)->getJson('/api/v1/shipments');

        $response->assertOk();
    }
}
