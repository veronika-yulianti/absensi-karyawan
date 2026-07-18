<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AttendanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $attendanceId = $this->route('attendance')?->id;

        return [
            'employee_id' => ['required', 'exists:employees,id'],
            'tanggal' => ['required', 'date', 'unique:attendances,tanggal,'.$attendanceId.',employee_id,'.$this->input('employee_id')],
            'jam_masuk' => ['nullable', 'date_format:H:i'],
            'jam_keluar' => ['nullable', 'date_format:H:i'],
            'status' => ['required', 'in:Hadir,Terlambat,Izin,Sakit,Alpha'],
            'keterangan' => ['nullable', 'string'],
        ];
    }
}
