<?php
namespace Database\Migrations;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(){
        Schema::create('stories', function(Blueprint $table){
            $table->id();
            $table->unsignedBigInteger('institution_id');
            $table->unsignedBigInteger('user_id');
            $table->string('title');
            $table->text('content')->nullable();
            $table->string('image_path')->nullable();
            $table->enum('status',['pending','published','rejected'])->default('pending');
            $table->unsignedBigInteger('moderated_by')->nullable();
            $table->dateTime('moderated_at')->nullable();
            $table->timestamps();
        });
    }
    public function down(){ Schema::dropIfExists('stories'); }
};
