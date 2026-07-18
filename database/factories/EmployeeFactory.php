<?php

namespace Database\Factories;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use Illuminate\Database\Eloquent\Factories\Factory;

class EmployeeFactory extends Factory
{
    protected $model = Employee::class;

    public function definition(): array
    {
        $jenisKelamin = fake()->randomElement(['Laki-laki', 'Perempuan']);

        return [
            'department_id' => Department::factory(),
            'position_id' => Position::factory(),
            'nik' => fake()->unique()->numerify('NIK-#####'),
            'nama' => fake()->name($jenisKelamin === 'Laki-laki' ? 'male' : 'female'),
            'jenis_kelamin' => $jenisKelamin,
            'tanggal_lahir' => fake()->dateTimeBetween('-40 years', '-22 years'),
            'email' => fake()->unique()->safeEmail(),
            'telepon' => fake()->numerify('08##########'),
            'alamat' => fake()->address(),
            'foto' => null,
        ];
    }
}
