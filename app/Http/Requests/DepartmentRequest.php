<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DepartmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $departmentId = $this->route('department')?->id;

        return [
            'nama' => ['required', 'string', 'max:255', 'unique:departments,nama,'.$departmentId],
            'deskripsi' => ['nullable', 'string'],
        ];
    }
}
