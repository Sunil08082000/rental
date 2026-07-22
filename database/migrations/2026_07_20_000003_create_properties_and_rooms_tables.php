<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Room Owner
            $table->string('name');
            $table->enum('property_type', ['apartment', 'villa', 'building', 'house'])->default('building');
            $table->text('address');
            $table->string('city')->index();
            $table->string('area')->index();
            $table->string('pincode')->nullable()->index();
            $table->decimal('lat', 10, 7)->nullable();
            $table->decimal('lng', 10, 7)->nullable();
            $table->text('description')->nullable();
            $table->text('rules')->nullable();
            $table->json('amenities')->nullable(); // JSON list of property amenities
            $table->string('cover_image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained('properties')->onDelete('cascade');
            $table->foreignId('owner_id')->constrained('users')->onDelete('cascade');
            $table->string('room_number');
            $table->string('room_name')->nullable();
            $table->integer('floor_number')->default(1);
            $table->enum('room_type', ['single', 'double', 'sharing', 'bhk', 'pg'])->default('single');
            $table->decimal('monthly_rent', 10, 2);
            $table->decimal('security_deposit', 10, 2)->default(0);
            $table->decimal('maintenance_charge', 10, 2)->default(0);
            $table->decimal('electricity_charge', 10, 2)->default(0);
            $table->decimal('water_charge', 10, 2)->default(0);
            $table->string('room_size')->nullable(); // e.g. "250 sqft"
            $table->integer('occupancy')->default(0);
            $table->integer('max_occupancy')->default(1);
            $table->enum('available_status', ['vacant', 'occupied', 'maintenance'])->default('vacant')->index();
            $table->date('available_from')->nullable();
            $table->text('description')->nullable();
            $table->json('facilities')->nullable(); // WiFi, AC, TV, Parking, Kitchen, Attached Bathroom, Laundry, RO Water, Balcony, Power Backup, CCTV, Security, Lift, Furnished, Semi Furnished, Pet Friendly
            $table->string('cover_image')->nullable();
            $table->json('images')->nullable();
            $table->enum('gender_preference', ['any', 'male', 'female', 'family'])->default('any');
            $table->boolean('is_featured')->default(false);
            $table->integer('views_count')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rooms');
        Schema::dropIfExists('properties');
    }
};
