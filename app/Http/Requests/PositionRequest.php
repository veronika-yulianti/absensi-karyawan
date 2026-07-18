<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PositionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $positionId = $this->route('position')?->id;

        return [
            'nama' => ['required', 'string', 'max:255', 'unique:positions,nama,'.$positionId],
            'deskripsi' => ['nullable', 'string'],
        ];
    }
}
