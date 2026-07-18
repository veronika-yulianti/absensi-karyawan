<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Department;
use App\Models\Employee;
use Illuminate\View\View;

class LandingPageController extends Controller
{
    public function __invoke(): View
    {
        $stats = [
            'total_employees' => Employee::count(),
            'total_departments' => Department::count(),
            'today_attendance' => Attendance::where('tanggal', today())->count(),
        ];

        return view('landing', compact('stats'));
    }
}
