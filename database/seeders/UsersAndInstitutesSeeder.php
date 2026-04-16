<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Institute;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UsersAndInstitutesSeeder extends Seeder
{
    public function run(): void
    {
        // Create an institute structure
        $institute = Institute::create([
            'name' => 'Global Academy',
            'domain' => 'globalacademy.example.com',
            'email' => 'contact@globalacademy.example.com',
            'phone' => '+1234567890',
            'is_active' => true,
        ]);

        // Create Super Admin (System-wide, no specific institute usually, but we can assign null or an arbitrary one)
        $superAdmin = User::create([
            'name' => 'Superadmin User',
            'email' => 'superadmin@example.com',
            'password' => Hash::make('password'),
            'institute_id' => null,
        ]);
        $superAdmin->assignRole('Superadmin');

        // Create Institute Admin
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@globalacademy.example.com',
            'password' => Hash::make('password'),
            'institute_id' => $institute->id,
        ]);
        $admin->assignRole('Admin');

        // Create Teacher
        $teacher = User::create([
            'name' => 'Teacher User',
            'email' => 'teacher@globalacademy.example.com',
            'password' => Hash::make('password'),
            'institute_id' => $institute->id,
        ]);
        $teacher->assignRole('Teacher');

        // Create Student
        $student = User::create([
            'name' => 'Student User',
            'email' => 'student@globalacademy.example.com',
            'password' => Hash::make('password'),
            'institute_id' => $institute->id,
        ]);
        $student->assignRole('Student');

        // Create Parent
        $parent = User::create([
            'name' => 'Parent User',
            'email' => 'parent@globalacademy.example.com',
            'password' => Hash::make('password'),
            'institute_id' => $institute->id,
        ]);
        $parent->assignRole('Parent');

        // Create Guest
        $guest = User::create([
            'name' => 'Guest User',
            'email' => 'guest@globalacademy.example.com',
            'password' => Hash::make('password'),
            'institute_id' => $institute->id,
        ]);
        $guest->assignRole('Guest');
    }
}
