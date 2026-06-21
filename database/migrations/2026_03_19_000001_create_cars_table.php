<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('model');
            $table->string('brand');
            $table->string('car_number')->unique();
            $table->enum('car_type', ['sedan', 'suv', 'hatchback', 'minivan', 'luxury', 'electric']);
            $table->integer('seats');
            $table->decimal('price_per_km', 8, 2)->default(0);
            $table->decimal('price_per_day', 8, 2)->default(0);
            $table->string('color')->nullable();
            $table->string('fuel_type')->default('petrol');
            $table->string('transmission')->default('manual');
            $table->text('description')->nullable();
            $table->json('images')->nullable();
            $table->string('image')->nullable();
            $table->enum('status', ['available', 'booked', 'maintenance', 'inactive'])->default('available');
            $table->unsignedBigInteger('driver_id')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('current_location')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
