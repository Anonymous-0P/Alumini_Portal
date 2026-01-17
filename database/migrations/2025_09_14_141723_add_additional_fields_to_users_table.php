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
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 15)->nullable()->after('email');
            $table->string('current_company')->nullable()->after('graduation_year');
            $table->string('current_position')->nullable()->after('current_company');
            $table->string('location')->nullable()->after('current_position');
            $table->string('linkedin_url')->nullable()->after('location');
            $table->timestamp('last_login_at')->nullable()->after('updated_at');
            $table->timestamp('last_logout_at')->nullable()->after('last_login_at');
            $table->string('remember_token')->nullable()->after('last_logout_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'phone',
                'current_company',
                'current_position',
                'location',
                'linkedin_url',
                'last_login_at',
                'last_logout_at',
                'remember_token'
            ]);
        });
    }
};
