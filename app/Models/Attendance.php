<?php

namespace App\Models;

use Database\Factories\AttendanceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['employee_id', 'tanggal', 'jam_masuk', 'jam_keluar', 'status', 'keterangan'])]
class Attendance extends Model
{
    /** @use HasFactory<AttendanceFactory> */
    use HasFactory;

    protected $casts = [
        'tanggal' => 'date',
    ];

    /** @return BelongsTo<Employee, Attendance> */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
