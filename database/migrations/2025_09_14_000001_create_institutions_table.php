<?php
namespace Database\Migrations;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(){
        Schema::create('institutions', function(Blueprint $table){
            $table->id();
            $table->string('name');
            $table->string('subdomain')->unique();
            $table->string('brand_logo')->nullable();
            $table->string('brand_color_primary',7)->nullable();
            $table->string('brand_color_accent',7)->nullable();
            $table->json('smtp_settings')->nullable();
            $table->timestamps();
        });
    }
    public function down(){ Schema::dropIfExists('institutions'); }
};
