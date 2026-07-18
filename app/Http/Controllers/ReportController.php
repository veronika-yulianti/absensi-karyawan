<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Department;
use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $bulan = $request->input('bulan', Carbon::now()->format('Y-m'));
        $startOfMonth = Carbon::parse($bulan)->startOfMonth();
        $endOfMonth = Carbon::parse($bulan)->endOfMonth();

        $query = Attendance::with(['employee.department', 'employee.position'])
            ->whereBetween('tanggal', [$startOfMonth, $endOfMonth]);

        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->input('employee_id'));
        }

        if ($request->filled('department_id')) {
            $query->whereHas('employee', fn ($q) => $q->where('department_id', $request->input('department_id')));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $attendances = $query->latest('tanggal')->get();

        $totalHadir = $attendances->where('status', 'Hadir')->count();
        $totalTerlambat = $attendances->where('status', 'Terlambat')->count();
        $totalIzin = $attendances->where('status', 'Izin')->count();
        $totalSakit = $attendances->where('status', 'Sakit')->count();
        $totalAlpha = $attendances->where('status', 'Alpha')->count();

        $employees = Employee::orderBy('nama')->get();
        $departments = Department::orderBy('nama')->get();

        return view('reports.index', compact(
            'attendances', 'employees', 'departments', 'bulan',
            'totalHadir', 'totalTerlambat', 'totalIzin', 'totalSakit', 'totalAlpha'
        ));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $bulan = $request->input('bulan', Carbon::now()->format('Y-m'));
        $startOfMonth = Carbon::parse($bulan)->startOfMonth();
        $endOfMonth = Carbon::parse($bulan)->endOfMonth();

        $query = Attendance::with(['employee.department', 'employee.position'])
            ->whereBetween('tanggal', [$startOfMonth, $endOfMonth]);

        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->input('employee_id'));
        }

        if ($request->filled('department_id')) {
            $query->whereHas('employee', fn ($q) => $q->where('department_id', $request->input('department_id')));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $attendances = $query->orderBy('tanggal')->orderBy('employee_id')->get();

        $filename = 'laporan-absensi-'.$bulan.'.csv';

        return response()->stream(function () use ($attendances) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, ['No', 'NIK', 'Nama Karyawan', 'Departemen', 'Jabatan', 'Tanggal', 'Jam Masuk', 'Jam Keluar', 'Status', 'Keterangan']);

            $no = 1;
            foreach ($attendances as $att) {
                fputcsv($handle, [
                    $no++,
                    $att->employee->nik,
                    $att->employee->nama,
                    $att->employee->department->nama,
                    $att->employee->position->nama,
                    $att->tanggal->format('d/m/Y'),
                    $att->jam_masuk ?? '-',
                    $att->jam_keluar ?? '-',
                    $att->status,
                    $att->keterangan ?? '',
                ]);
            }

            fclose($handle);
        }, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }
}
