<?php
namespace Database\Migrations;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(){
        Schema::create('chapters', function(Blueprint $table){
            $table->id();
            $table->unsignedBigInteger('institution_id');
            $table->string('name');
            $table->string('city',100)->nullable();
            $table->timestamps();
            $table->unique(['institution_id','name']);
        });
    }
    public function down(){ Schema::dropIfExists('chapters'); }
};
