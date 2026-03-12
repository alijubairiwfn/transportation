<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('shipments', function (Blueprint $table): void {
            $table->id();
            $table->string('reference_number')->unique();
            $table->string('origin');
            $table->string('destination');
            $table->enum('status', ['planned', 'in_transit', 'delivered', 'cancelled'])->default('planned');
            $table->timestamp('scheduled_pickup_at')->nullable();
            $table->timestamp('scheduled_delivery_at')->nullable();
            $table->string('vehicle_registration', 20)->nullable();
            $table->string('driver_name')->nullable();
            $table->string('customer_name');
            $table->timestamps();
            $table->index(['status', 'scheduled_pickup_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};
