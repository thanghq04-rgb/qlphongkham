<?php

namespace Database\Factories;

use App\Models\Clinic;
use Illuminate\Database\Eloquent\Factories\Factory;

class DoctorFactory extends Factory
{
    public function definition(): array
    {
        $specializations = [
            'Tim mạch', 'Nội khoa', 'Ngoại khoa', 'Nhi khoa', 
            'Sản phụ khoa', 'Da liễu', 'Mắt', 'Tai mũi họng',
            'Thần kinh', 'Tâm thần', 'Ung bướu', 'Y học cổ truyền'
        ];

        return [
            'name' => 'BS. ' . fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'specialization' => fake()->randomElement($specializations),
            'experience' => fake()->numberBetween(1, 30),
            'qualification' => fake()->randomElement([
                'Tiến sĩ Y khoa',
                'Thạc sĩ Y khoa',
                'Bác sĩ Chuyên khoa I',
                'Bác sĩ Chuyên khoa II',
                'Bác sĩ Đa khoa'
            ]),
            'clinic_id' => Clinic::factory(),
            'status' => 'active',
        ];
    }
}

