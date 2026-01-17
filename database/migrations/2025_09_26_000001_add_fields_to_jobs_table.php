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
        Schema::table('jobs', function (Blueprint $table) {
            // Basic job information
            $table->string('company')->after('title');
            $table->string('location')->after('company');
            $table->enum('job_type', ['full-time', 'part-time', 'contract', 'internship', 'remote'])->after('location');
            $table->enum('experience_level', ['entry', 'mid', 'senior', 'lead'])->after('job_type');
            
            // Salary information
            $table->decimal('salary_min', 12, 2)->nullable()->after('experience_level');
            $table->decimal('salary_max', 12, 2)->nullable()->after('salary_min');
            $table->string('currency', 10)->default('INR')->after('salary_max');
            
            // Job details
            $table->text('requirements')->nullable()->after('description');
            $table->text('benefits')->nullable()->after('requirements');
            
            // Application information
            $table->string('application_url')->nullable()->after('benefits');
            $table->string('application_email')->nullable()->after('application_url');
            $table->datetime('application_deadline')->nullable()->after('application_email');
            
            // Contact information
            $table->string('contact_person')->nullable()->after('application_deadline');
            $table->string('contact_email')->nullable()->after('contact_person');
            $table->string('contact_phone', 20)->nullable()->after('contact_email');
            
            // Additional fields
            $table->json('skills_required')->nullable()->after('contact_phone');
            $table->unsignedBigInteger('department_preference')->nullable()->after('skills_required');
            $table->boolean('is_featured')->default(false)->after('is_active');
            
            // Foreign key constraints
            $table->foreign('institution_id')->references('id')->on('institutions')->onDelete('cascade');
            $table->foreign('posted_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('department_preference')->references('id')->on('departments')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jobs', function (Blueprint $table) {
            // Drop foreign keys first
            $table->dropForeign(['institution_id']);
            $table->dropForeign(['posted_by']);
            $table->dropForeign(['department_preference']);
            
            // Drop columns
            $table->dropColumn([
                'company',
                'location',
                'job_type',
                'experience_level',
                'salary_min',
                'salary_max',
                'currency',
                'requirements',
                'benefits',
                'application_url',
                'application_email',
                'application_deadline',
                'contact_person',
                'contact_email',
                'contact_phone',
                'skills_required',
                'department_preference',
                'is_featured'
            ]);
        });
    }
};
