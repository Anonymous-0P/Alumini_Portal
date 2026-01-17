<?php
namespace Database\Migrations;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(){
        Schema::create('jobs', function(Blueprint $table){
            $table->id();
            $table->unsignedBigInteger('institution_id');
            $table->string('title');
            $table->text('description')->nullable();
            $table->unsignedBigInteger('posted_by')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }
    public function down(){ Schema::dropIfExists('jobs'); }
};
