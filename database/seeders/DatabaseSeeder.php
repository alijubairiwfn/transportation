<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Modules\Transportation\Models\Shipment;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->create([
            'name' => 'Platform Admin',
            'email' => 'admin@transportation.local',
            'password' => bcrypt('ChangeMe123!'),
            'role' => 'admin',
        ]);

        Shipment::factory()->count(25)->create();
    }
}
