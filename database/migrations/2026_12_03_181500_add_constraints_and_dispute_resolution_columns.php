<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('handovers', function (Blueprint $table): void {
            $table->timestamp('dispute_resolved_at')->nullable()->after('dispute_reason');
            $table->foreignId('dispute_resolved_by')->nullable()->after('dispute_resolved_at')->constrained('users')->nullOnDelete();
            $table->text('dispute_resolution_notes')->nullable()->after('dispute_resolved_by');
        });

        // Partial unique indexes supported by PostgreSQL and SQLite 3.8+
        DB::statement("CREATE UNIQUE INDEX claims_one_active_approved_per_item ON claims (item_id) WHERE status IN ('approved', 'completed')");
        DB::statement("CREATE UNIQUE INDEX claims_one_active_approved_per_lost_item ON claims (lost_item_id) WHERE lost_item_id IS NOT NULL AND status IN ('approved', 'completed')");
    }

    public function down(): void
    {
        DB::statement('DROP INDEX IF EXISTS claims_one_active_approved_per_lost_item');
        DB::statement('DROP INDEX IF EXISTS claims_one_active_approved_per_item');

        Schema::table('handovers', function (Blueprint $table): void {
            $table->dropForeign(['dispute_resolved_by']);
            $table->dropColumn([
                'dispute_resolved_at',
                'dispute_resolved_by',
                'dispute_resolution_notes',
            ]);
        });
    }
};
