<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        $departments = Department::factory()->count(5)->create();
        $positions = Position::factory()->count(6)->create();

        $employees = collect();
        foreach (range(1, 15) as $i) {
            $employees->push(Employee::factory()->create([
                'department_id' => $departments->random()->id,
                'position_id' => $positions->random()->id,
            ]));
        }

        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        $current = $startOfMonth->copy();

        while ($current->lte($endOfMonth)) {
            if ($current->isWeekend()) {
                $current->addDay();

                continue;
            }

            foreach ($employees as $employee) {
                $rand = mt_rand(1, 100);

                if ($rand <= 70) {
                    Attendance::factory()->hadir($current->copy())->create([
                        'employee_id' => $employee->id,
                    ]);
                } elseif ($rand <= 85) {
                    Attendance::factory()->terlambat($current->copy())->create([
                        'employee_id' => $employee->id,
                    ]);
                } elseif ($rand <= 93) {
                    Attendance::factory()->izin($current->copy())->create([
                        'employee_id' => $employee->id,
                    ]);
                } elseif ($rand <= 98) {
                    Attendance::factory()->sakit($current->copy())->create([
                        'employee_id' => $employee->id,
                    ]);
                }
                // 2% alpha: no record created
            }

            $current->addDay();
        }
    }
}
