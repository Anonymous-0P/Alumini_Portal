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
        // Check if posts table exists and add missing columns
        if (Schema::hasTable('posts')) {
            Schema::table('posts', function (Blueprint $table) {
                // Add rejected_at column if it doesn't exist
                if (!Schema::hasColumn('posts', 'rejected_at')) {
                    $table->timestamp('rejected_at')->nullable()->after('rejected_reason');
                }
                
                // Add rejected_reason column if it doesn't exist
                if (!Schema::hasColumn('posts', 'rejected_reason')) {
                    $table->text('rejected_reason')->nullable()->after('approved_at');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('posts')) {
            Schema::table('posts', function (Blueprint $table) {
                if (Schema::hasColumn('posts', 'rejected_at')) {
                    $table->dropColumn('rejected_at');
                }
                if (Schema::hasColumn('posts', 'rejected_reason')) {
                    $table->dropColumn('rejected_reason');
                }
            });
        }
    }
};
