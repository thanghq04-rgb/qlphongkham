<?php

namespace Database\Factories;

use App\Models\Doctor;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AppointmentFactory extends Factory
{
    public function definition(): array
    {
        $date = fake()->dateTimeBetween('now', '+30 days');
        
        return [
            'user_id' => User::factory(),
            'doctor_id' => Doctor::factory(),
            'appointment_date' => $date,
            'appointment_time' => fake()->time('H:i'),
            'status' => fake()->randomElement(['pending', 'confirmed', 'completed', 'cancelled']),
            'notes' => fake()->optional()->sentence(),
            'patient_name' => fake()->name(),
            'patient_phone' => fake()->phoneNumber(),
            'patient_email' => fake()->optional()->safeEmail(),
        ];
    }
}

