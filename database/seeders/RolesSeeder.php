<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Role;

class RolesSeeder extends Seeder {
    public function run(){
        $roles = [
            [
                'name' => 'super_admin',
                'display_name' => 'Super Administrator',
                'description' => 'Full system access, can manage all institutions and users',
                'hierarchy_level' => 100,
                'permissions' => [
                    'manage_institutions',
                    'manage_users',
                    'manage_departments',
                    'manage_chapters',
                    'manage_events',
                    'manage_news',
                    'manage_jobs',
                    'view_audit_logs',
                    'system_settings'
                ]
            ],
            [
                'name' => 'department_admin',
                'display_name' => 'Department Administrator',
                'description' => 'Manages specific department within an institution',
                'hierarchy_level' => 75,
                'permissions' => [
                    'manage_department_users',
                    'manage_department_events',
                    'manage_department_news',
                    'view_department_reports'
                ]
            ],
            [
                'name' => 'chapter_admin',
                'display_name' => 'Chapter Administrator',
                'description' => 'Manages specific chapter/branch',
                'hierarchy_level' => 50,
                'permissions' => [
                    'manage_chapter_users',
                    'manage_chapter_events',
                    'manage_chapter_news'
                ]
            ],
            [
                'name' => 'alumnus',
                'display_name' => 'Alumni',
                'description' => 'Regular alumni user with standard access',
                'hierarchy_level' => 25,
                'permissions' => [
                    'view_directory',
                    'attend_events',
                    'view_news',
                    'update_profile',
                    'view_jobs'
                ]
            ],
            [
                'name' => 'guest',
                'display_name' => 'Guest',
                'description' => 'Limited access visitor',
                'hierarchy_level' => 10,
                'permissions' => [
                    'view_public_content'
                ]
            ]
        ];

        foreach ($roles as $roleData) {
            Role::updateOrCreate(
                ['name' => $roleData['name']],
                $roleData
            );
        }

        $this->command->info('Roles table populated with ' . count($roles) . ' roles');
    }
}
