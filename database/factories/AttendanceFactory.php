<?php

namespace Database\Factories;

use App\Models\Attendance;
use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

class AttendanceFactory extends Factory
{
    protected $model = Attendance::class;

    public function definition(): array
    {
        return [
            'employee_id' => Employee::factory(),
            'tanggal' => fake()->dateTimeThisMonth(),
            'jam_masuk' => null,
            'jam_keluar' => null,
            'status' => 'Hadir',
            'keterangan' => null,
        ];
    }

    public function hadir(?Carbon $tanggal = null): static
    {
        $jamMasuk = fake()->time('H:i', '08:00');

        return $this->state(fn () => [
            'tanggal' => $tanggal ?? fake()->dateTimeThisMonth(),
            'jam_masuk' => $jamMasuk,
            'jam_keluar' => fake()->time('H:i', '17:00'),
            'status' => 'Hadir',
            'keterangan' => null,
        ]);
    }

    public function terlambat(?Carbon $tanggal = null): static
    {
        return $this->state(fn () => [
            'tanggal' => $tanggal ?? fake()->dateTimeThisMonth(),
            'jam_masuk' => fake()->time('H:i', '08:30'),
            'jam_keluar' => fake()->time('H:i', '17:00'),
            'status' => 'Terlambat',
            'keterangan' => null,
        ]);
    }

    public function izin(?Carbon $tanggal = null): static
    {
        return $this->state(fn () => [
            'tanggal' => $tanggal ?? fake()->dateTimeThisMonth(),
            'jam_masuk' => null,
            'jam_keluar' => null,
            'status' => 'Izin',
            'keterangan' => fake()->randomElement(['Izin keperluan pribadi', 'Izin keluarga', 'Izin urusan dinas']),
        ]);
    }

    public function sakit(?Carbon $tanggal = null): static
    {
        return $this->state(fn () => [
            'tanggal' => $tanggal ?? fake()->dateTimeThisMonth(),
            'jam_masuk' => null,
            'jam_keluar' => null,
            'status' => 'Sakit',
            'keterangan' => fake()->randomElement(['Sakit flu', 'Sakit perut', 'Demam', 'Sakit kepala']),
        ]);
    }
}
