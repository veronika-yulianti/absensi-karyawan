<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $today = Carbon::today();

        $stats = [
            'total_employees' => Employee::count(),
            'total_departments' => Department::count(),
            'total_positions' => Position::count(),
            'today_present' => Attendance::where('tanggal', $today)->where('status', 'Hadir')->count(),
            'today_late' => Attendance::where('tanggal', $today)->where('status', 'Terlambat')->count(),
            'today_absent' => Employee::count() - Attendance::where('tanggal', $today)->count(),
        ];

        $todayAttendances = Attendance::with('employee')
            ->where('tanggal', $today)
            ->get();

        $recentEmployees = Employee::with(['department', 'position'])
            ->latest()
            ->take(5)
            ->get();

        $weeklyAttendance = $this->getWeeklyAttendance();

        return view('dashboard', compact('stats', 'todayAttendances', 'recentEmployees', 'weeklyAttendance'));
    }

    private function getWeeklyAttendance(): Collection
    {
        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();

        $data = Attendance::whereBetween('tanggal', [$startOfWeek, $endOfWeek])
            ->where('status', 'Hadir')
            ->selectRaw('tanggal, count(*) as count')
            ->groupBy('tanggal')
            ->pluck('count', 'tanggal');

        $result = collect();
        for ($date = $startOfWeek->copy(); $date->lte($endOfWeek); $date->addDay()) {
            $result->put($date->format('Y-m-d'), $data->get($date->format('Y-m-d'), 0));
        }

        return $result;
    }
}
