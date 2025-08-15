<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       $superadmin= Role::create(['name' => 'Super Admin']);
        $admin = Role::create(['name' => 'Admin']);
        // $role = Role::create(['name' => 'Admin', 'guard_name' => 'web']);
        // $teacher = Role::create(['name' => 'Teacher']);
        // $student = Role::create(['name' => 'Student']);
        

        $admin->givePermissionTo([
            
            'create-role',
            'edit-role',
            'delete-role',
            'create-user',
            'edit-user',
            'delete-user',
            'create-permission',
            'edit-permission',
            'delete-permission',
            'view-school',
            'create-teacher',
            'edit-teacher',
            'delete-teacher',
            'create-student',
            'edit-student',
            'view-student',
            'delete-student'
        ]);

        // $teacher->givePermissionTo([
        //     'view-student',
            
        // ]);
        // $student->givePermissionTo([
        //     'view-student',
           
        // ]);
    }
}