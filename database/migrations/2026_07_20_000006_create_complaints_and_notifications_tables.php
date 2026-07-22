<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained('rooms')->onDelete('cascade');
            $table->foreignId('tenant_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('owner_id')->constrained('users')->onDelete('cascade');
            $table->enum('category', ['electricity', 'water', 'cleaning', 'dustbin', 'internet', 'security', 'parking', 'furniture', 'other'])->default('other');
            $table->enum('priority', ['low', 'medium', 'high', 'emergency'])->default('medium');
            $table->string('title');
            $table->text('description');
            $table->enum('status', ['pending', 'replied', 'resolved', 'rejected'])->default('pending');
            $table->text('owner_reply')->nullable();
            $table->string('image_path')->nullable();
            $table->timestamps();
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('title');
            $table->text('message');
            $table->string('type')->default('general'); // rent_due, bill_added, complaint_reply, booking_status, payment_received, subscription_expiring
            $table->boolean('is_read')->default(false);
            $table->json('data')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('complaints');
    }
};
