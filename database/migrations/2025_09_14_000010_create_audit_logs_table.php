<?php
namespace Database\Migrations;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(){
        Schema::create('audit_logs', function(Blueprint $table){
            $table->id();
            $table->unsignedBigInteger('institution_id')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('action',150);
            $table->string('resource_type',50)->nullable();
            $table->string('resource_id',50)->nullable();
            $table->json('meta')->nullable();
            $table->string('ip_address',45)->nullable();
            $table->timestamps();
            $table->index(['institution_id','created_at']);
        });
    }
    public function down(){ Schema::dropIfExists('audit_logs'); }
};
