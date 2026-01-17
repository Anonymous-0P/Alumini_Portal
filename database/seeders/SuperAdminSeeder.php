<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder {
    public function run(){
        DB::table('users')->insert([
            'institution_id'=>1,
            'name'=>'Platform Super Admin',
            'email'=>'admin@demo.local',
            'password'=>Hash::make('password'),
            'role'=>'super_admin',
            'status'=>'approved',
            'created_at'=>now(),
            'updated_at'=>now()
        ]);
    }
}
