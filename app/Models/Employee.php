<?php

namespace App\Models;

use Database\Factories\EmployeeFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'department_id',
    'position_id',
    'nik',
    'nama',
    'jenis_kelamin',
    'tanggal_lahir',
    'email',
    'telepon',
    'alamat',
    'foto',
])]
class Employee extends Model
{
    /** @use HasFactory<EmployeeFactory> */
    use HasFactory;

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    /** @return BelongsTo<Department, Employee> */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /** @return BelongsTo<Position, Employee> */
    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class);
    }

    /** @return HasMany<Attendance> */
    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }
}
