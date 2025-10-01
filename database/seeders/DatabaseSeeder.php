<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Job;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create admin user
        User::create([
            'name' => 'Admin',
            'email' => 'admin@jobportal.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create jobseeker user
        User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => Hash::make('password'),
            'phone' => '08123456789',
            'address' => 'Jl. Contoh No. 123',
            'role' => 'jobseeker',
        ]);

        // Create sample jobs
        Job::create([
            'title' => 'Software Developer',
            'description' => 'Kami mencari software developer yang berpengalaman dalam pengembangan aplikasi web menggunakan Laravel dan React.',
            'company' => 'PT Tech Indonesia',
            'location' => 'Jakarta',
        ]);

        Job::create([
            'title' => 'Marketing Manager',
            'description' => 'Posisi marketing manager untuk mengembangkan strategi pemasaran digital dan konvensional.',
            'company' => 'PT Marketing Pro',
            'location' => 'Surabaya',
        ]);
    }
}
