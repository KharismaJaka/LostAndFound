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
        Schema::table('items', function (Blueprint $table) {
            $table->decimal('latitude', 9, 6)->nullable()->after('location_id');
            $table->decimal('longitude', 9, 6)->nullable()->after('latitude');
            $table->string('location_detail', 500)->nullable()->after('longitude');

            $table->index(['latitude', 'longitude'], 'items_lat_lng_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->dropIndex('items_lat_lng_index');
            $table->dropColumn(['latitude', 'longitude', 'location_detail']);
        });
    }
};
