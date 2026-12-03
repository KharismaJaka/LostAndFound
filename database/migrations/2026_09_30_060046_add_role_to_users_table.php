<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 30)->nullable()->after('email');
            $table->string('student_number', 50)->nullable()->unique()->after('phone');
            $table->string('role', 30)->default('user')->index()->after('password');
            $table->string('status', 30)->default('pending')->index()->after('role');
            $table->string('profile_photo')->nullable()->after('status');
            $table->timestamp('verified_at')->nullable()->after('profile_photo');
            $table->foreignId('verified_by')->nullable()->after('verified_at')->constrained('users')->nullOnDelete();
            $table->text('rejection_reason')->nullable()->after('verified_by');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['verified_by']);
            $table->dropColumn([
                'phone',
                'student_number',
                'role',
                'status',
                'profile_photo',
                'verified_at',
                'verified_by',
                'rejection_reason',
            ]);
        });
    }
};
