<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        $employee = $user->employee;

        $today = Carbon::today();
        $todayAttendance = $employee
            ? Attendance::where('employee_id', $employee->id)->where('tanggal', $today)->first()
            : null;

        $recentAttendances = $employee
            ? Attendance::where('employee_id', $employee->id)
                ->latest('tanggal')
                ->take(10)
                ->get()
            : collect();

        $jam_masuk_kantor = '08:00';

        return view('attendances.index', compact('employee', 'todayAttendance', 'recentAttendances', 'jam_masuk_kantor', 'today'));
    }

    public function checkIn(): RedirectResponse
    {
        $user = auth()->user();
        $employee = $user->employee;

        if (! $employee) {
            return redirect()->route('attendances.index')->with('error', 'Data karyawan tidak ditemukan.');
        }

        $today = Carbon::today();

        $existing = Attendance::where('employee_id', $employee->id)->where('tanggal', $today)->first();

        if ($existing) {
            return redirect()->route('attendances.index')->with('error', 'Anda sudah melakukan check-in hari ini.');
        }

        $now = Carbon::now();
        $jamMasukKantor = Carbon::today()->setTime(8, 0);
        $status = $now->gt($jamMasukKantor) ? 'Terlambat' : 'Hadir';

        Attendance::create([
            'employee_id' => $employee->id,
            'tanggal' => $today,
            'jam_masuk' => $now->format('H:i'),
            'status' => $status,
        ]);

        $message = $status === 'Terlambat'
            ? 'Check-in berhasil (terlambat). Jam masuk: '.$now->format('H:i')
            : 'Check-in berhasil. Jam masuk: '.$now->format('H:i');

        return redirect()->route('attendances.index')->with('success', $message);
    }

    public function checkOut(): RedirectResponse
    {
        $user = auth()->user();
        $employee = $user->employee;

        if (! $employee) {
            return redirect()->route('attendances.index')->with('error', 'Data karyawan tidak ditemukan.');
        }

        $today = Carbon::today();

        $attendance = Attendance::where('employee_id', $employee->id)->where('tanggal', $today)->first();

        if (! $attendance) {
            return redirect()->route('attendances.index')->with('error', 'Anda belum check-in hari ini.');
        }

        if ($attendance->jam_keluar) {
            return redirect()->route('attendances.index')->with('error', 'Anda sudah melakukan check-out hari ini.');
        }

        $now = Carbon::now();
        $attendance->update(['jam_keluar' => $now->format('H:i')]);

        return redirect()->route('attendances.index')->with('success', 'Check-out berhasil. Jam keluar: '.$now->format('H:i'));
    }

    public function admin(): View
    {
        $query = Attendance::with(['employee.department', 'employee.position'])
            ->when(request('tanggal'), fn ($q, $t) => $q->where('tanggal', $t))
            ->when(request('employee_id'), fn ($q, $id) => $q->where('employee_id', $id))
            ->when(request('status'), fn ($q, $s) => $q->where('status', $s))
            ->latest('tanggal');

        $attendances = $query->paginate(15)->withQueryString();

        $employees = Employee::orderBy('nama')->get();
        $today = Carbon::today()->toDateString();

        return view('attendances.admin', compact('attendances', 'employees', 'today'));
    }

    public function store(): RedirectResponse
    {
        $data = request()->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'tanggal' => ['required', 'date'],
            'jam_masuk' => ['nullable', 'date_format:H:i'],
            'jam_keluar' => ['nullable', 'date_format:H:i'],
            'status' => ['required', 'in:Hadir,Terlambat,Izin,Sakit,Alpha'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        $existing = Attendance::where('employee_id', $data['employee_id'])
            ->where('tanggal', $data['tanggal'])
            ->first();

        if ($existing) {
            $existing->update($data);

            return redirect()->route('attendances.admin')->with('success', 'Data absensi berhasil diperbarui.');
        }

        Attendance::create($data);

        return redirect()->route('attendances.admin')->with('success', 'Data absensi berhasil ditambahkan.');
    }
}
