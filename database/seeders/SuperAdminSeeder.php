<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Creating Super Admin User
        $superAdmin = User::create([
            'name' => 'super admin', 
            'email' =>'superadmin@gmail.com',
            'password' => Hash::make('superadmin'),
            'admin_id'=>1
        ]);
        $superAdmin->assignRole('Super Admin');

        // Creating Admin User
        $admin = User::create([
            'name' => 'admin', 
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin1234'),
            'admin_id'=>1
        ]);
        $admin->assignRole('Admin');

        // Creating Product Manager User
        // $teacher = User::create([
        //     'name' => 'teacher', 
        //     'email' => 'teacher@gmail.com',
        //     'password' => Hash::make('teacher1234'),
        //     'admin_id'=>2
        // ]);
        // $teacher->assignRole('Teacher');
        // $student = User::create([
        //     'name' => 'student', 
        //     'email' => 'student@gmail.com',
        //     'password' => Hash::make('student1234'),
        //     'admin_id'=>2
        // ]);
        // $student->assignRole('Student');
    }
    
}