<?php
namespace Database\Migrations;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(){
        Schema::create('users', function(Blueprint $table){
            $table->id();
            $table->unsignedBigInteger('institution_id');
            $table->string('name');
            $table->string('email');
            $table->string('password');
            $table->enum('role', ['super_admin','department_admin','chapter_admin','alumnus','guest'])->default('alumnus');
            $table->unsignedBigInteger('department_id')->nullable();
            $table->unsignedBigInteger('chapter_id')->nullable();
            $table->string('usn',50)->nullable();
            $table->smallInteger('graduation_year')->nullable();
            $table->string('profile_picture')->nullable();
            $table->enum('status', ['pending','approved','rejected'])->default('pending');
            $table->timestamps();
            $table->unique(['institution_id','email']);
            $table->index(['institution_id','role']);
        });
    }
    public function down(){ Schema::dropIfExists('users'); }
};
