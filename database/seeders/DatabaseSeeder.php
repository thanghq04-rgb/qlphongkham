<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Clinic;
use App\Models\Doctor;
use App\Models\Appointment;
use App\Models\ActivityNews;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Quản trị viên',
            'email' => 'admin@phongkham.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'phone' => '0123456789',
        ]);

        // Create sample customer
        User::create([
            'name' => 'Nguyễn Văn A',
            'email' => 'customer@example.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'phone' => '0987654321',
        ]);

        // Create clinics
        $clinics = Clinic::factory()->count(3)->create();

        // Create doctors
        $doctors = Doctor::factory()->count(10)->create();

        // Create appointments
        Appointment::factory()->count(20)->create();

        // Create activity news
        ActivityNews::factory()->count(5)->create([
            'status' => 'published',
        ]);
        ActivityNews::factory()->count(2)->create([
            'status' => 'draft',
        ]);
    }
}

