<?php
namespace Database\Migrations;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(){
        Schema::create('departments', function(Blueprint $table){
            $table->id();
            $table->unsignedBigInteger('institution_id');
            $table->string('name');
            $table->string('code',20)->nullable();
            $table->timestamps();
            $table->unique(['institution_id','name']);
        });
    }
    public function down(){ Schema::dropIfExists('departments'); }
};
