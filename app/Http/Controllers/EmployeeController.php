<?php

namespace App\Http\Controllers;

use App\Http\Requests\EmployeeRequest;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    public function index(): View
    {
        $employees = Employee::with(['department', 'position'])
            ->when(request('search'), function ($q, $s) {
                $q->where(function ($query) use ($s) {
                    $query->where('nama', 'like', "%{$s}%")
                        ->orWhere('nik', 'like', "%{$s}%")
                        ->orWhere('email', 'like', "%{$s}%");
                });
            })
            ->when(request('department_id'), fn ($q, $id) => $q->where('department_id', $id))
            ->when(request('position_id'), fn ($q, $id) => $q->where('position_id', $id))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $departments = Department::orderBy('nama')->get();
        $positions = Position::orderBy('nama')->get();

        return view('employees.index', compact('employees', 'departments', 'positions'));
    }

    public function create(): View
    {
        $departments = Department::orderBy('nama')->get();
        $positions = Position::orderBy('nama')->get();

        return view('employees.create', compact('departments', 'positions'));
    }

    public function store(EmployeeRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('employees', 'public');
        }

        Employee::create($data);

        return redirect()->route('employees.index')->with('success', 'Karyawan berhasil ditambahkan.');
    }

    public function show(Employee $employee): View
    {
        $employee->load(['department', 'position', 'attendances' => fn ($q) => $q->latest('tanggal')->take(10)]);

        return view('employees.show', compact('employee'));
    }

    public function edit(Employee $employee): View
    {
        $departments = Department::orderBy('nama')->get();
        $positions = Position::orderBy('nama')->get();

        return view('employees.edit', compact('employee', 'departments', 'positions'));
    }

    public function update(EmployeeRequest $request, Employee $employee): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('foto')) {
            if ($employee->foto) {
                Storage::disk('public')->delete($employee->foto);
            }
            $data['foto'] = $request->file('foto')->store('employees', 'public');
        }

        $employee->update($data);

        return redirect()->route('employees.index')->with('success', 'Karyawan berhasil diperbarui.');
    }

    public function destroy(Employee $employee): RedirectResponse
    {
        if ($employee->foto) {
            Storage::disk('public')->delete($employee->foto);
        }

        $employee->delete();

        return redirect()->route('employees.index')->with('success', 'Karyawan berhasil dihapus.');
    }
}
