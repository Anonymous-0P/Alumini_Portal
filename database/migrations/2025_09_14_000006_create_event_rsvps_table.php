<?php
namespace Database\Migrations;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(){
        Schema::create('event_rsvps', function(Blueprint $table){
            $table->id();
            $table->unsignedBigInteger('event_id');
            $table->unsignedBigInteger('user_id');
            $table->enum('status',['going','not_going','maybe'])->default('going');
            $table->timestamps();
            $table->unique(['event_id','user_id']);
        });
    }
    public function down(){ Schema::dropIfExists('event_rsvps'); }
};
