<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class InstitutionsSeeder extends Seeder {
    public function run(){
        DB::table('institutions')->insert([
            'name'=>'Demo College',
            'subdomain'=>'demo',
            'brand_logo'=>null,
            'brand_color_primary'=>'#1d4ed8',
            'brand_color_accent'=>'#9333ea',
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }
}
