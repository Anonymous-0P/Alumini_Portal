<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Department;
use App\Models\Institution;

class DepartmentsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all institutions
        $institutions = Institution::all();
        
        // Common engineering departments
        $departments = [
            [
                'name' => 'Computer Science & Engineering',
                'code' => 'CSE',
                'description' => 'Department of Computer Science and Engineering',
            ],
            [
                'name' => 'Electronics & Communication Engineering',
                'code' => 'ECE',
                'description' => 'Department of Electronics and Communication Engineering',
            ],
            [
                'name' => 'Mechanical Engineering',
                'code' => 'ME',
                'description' => 'Department of Mechanical Engineering',
            ],
            [
                'name' => 'Civil Engineering',
                'code' => 'CE',
                'description' => 'Department of Civil Engineering',
            ],
            [
                'name' => 'Information Science & Engineering',
                'code' => 'ISE',
                'description' => 'Department of Information Science and Engineering',
            ],
            [
                'name' => 'Electrical & Electronics Engineering',
                'code' => 'EEE',
                'description' => 'Department of Electrical and Electronics Engineering',
            ],
            [
                'name' => 'Chemical Engineering',
                'code' => 'CHE',
                'description' => 'Department of Chemical Engineering',
            ],
            [
                'name' => 'Biotechnology',
                'code' => 'BT',
                'description' => 'Department of Biotechnology',
            ],
            [
                'name' => 'Aerospace Engineering',
                'code' => 'AE',
                'description' => 'Department of Aerospace Engineering',
            ],
            [
                'name' => 'Industrial Engineering & Management',
                'code' => 'IEM',
                'description' => 'Department of Industrial Engineering and Management',
            ],
        ];
        
        // Create departments for each institution
        foreach ($institutions as $institution) {
            foreach ($departments as $department) {
                Department::create([
                    'institution_id' => $institution->id,
                    'name' => $department['name'],
                    'code' => $department['code'],
                    'description' => $department['description'],
                    'is_active' => true,
                ]);
            }
            
            // Log completion
            $this->command->info("Created departments for {$institution->name}");
        }
    }
}
