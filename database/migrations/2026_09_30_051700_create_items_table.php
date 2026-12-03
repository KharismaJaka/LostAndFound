<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();
            $table->foreignId('location_id')->constrained('locations')->restrictOnDelete();
            $table->foreignId('storage_location_id')->nullable()->constrained('storage_locations')->nullOnDelete();
            $table->string('inventory_code', 60)->nullable()->unique();
            $table->string('type', 20);
            $table->string('name');
            $table->text('description');
            $table->text('secret_details')->nullable();
            $table->date('event_date');
            $table->string('verification_status', 30)->default('pending');
            $table->string('lifecycle_status', 40);
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->foreignId('received_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('received_at')->nullable();
            $table->timestamps();

            $table->index(['type', 'verification_status', 'lifecycle_status'], 'items_catalog_idx');
            $table->index('event_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
