<?php

declare(strict_types=1);

namespace Tests\Unit;

use Modules\Transportation\Services\ShipmentService;
use PHPUnit\Framework\TestCase;

class ShipmentServiceTest extends TestCase
{
    public function test_service_class_exists(): void
    {
        $this->assertTrue(class_exists(ShipmentService::class));
    }
}
