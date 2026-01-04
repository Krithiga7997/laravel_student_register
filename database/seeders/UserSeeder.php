<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // User::create([
        //     'name' => 'HOD',
        //     'email' => 'hod@university.edu',
        //     'password' => Hash::make('hodpassword123'),
        //     'role' => 'hod'
        // ]);

        User::create([
            'name' => 'Student',
            'email' => 'student@university.edu',
            'password' => Hash::make('studentpassword123'),
            'role' => 'student'
        ]);
    }
}
