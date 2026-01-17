<?php
namespace Database\Migrations;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(){
        Schema::create('news', function(Blueprint $table){
            $table->id();
            $table->unsignedBigInteger('institution_id');
            $table->string('title');
            $table->text('content')->nullable();
            $table->enum('scope',['global','department','chapter'])->default('global');
            $table->unsignedBigInteger('scope_id')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->dateTime('published_at')->nullable();
            $table->timestamps();
        });
    }
    public function down(){ Schema::dropIfExists('news'); }
};
