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
        Schema::create('drivers', function (Blueprint $table) {
            $table->id();
            $table->string('employee_no')->unique();
            $table->string('name');
            $table->string('phone');
            $table->string('email')->nullable()->unique();
            $table->string('license_number')->unique();
            $table->string('license_class');
            $table->date('license_expires_at');
            $table->enum('availability_status', ['available', 'assigned', 'on_leave', 'suspended'])->default('available')->index();
            $table->unsignedInteger('years_experience')->default(0);
            $table->text('address')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('drivers');
    }
};
