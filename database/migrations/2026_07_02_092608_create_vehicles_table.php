<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('fleet_no')->unique();
            $table->string('registration_no')->unique();
            $table->string('make');
            $table->string('model');
            $table->unsignedSmallInteger('year');
            $table->unsignedSmallInteger('capacity');
            $table->unsignedInteger('mileage_km')->default(0);
            $table->enum('fuel_type', ['diesel', 'petrol', 'electric', 'hybrid'])->default('diesel');
            $table->decimal('fuel_tank_capacity_liters', 8, 2)->nullable();
            $table->enum('availability_status', ['available', 'assigned', 'maintenance', 'inactive'])->default('available')->index();
            $table->date('last_service_at')->nullable();
            $table->date('next_service_due_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
