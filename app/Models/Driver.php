<?php

namespace App\Models;

use Database\Factories\DriverFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Driver extends Model
{
    /** @use HasFactory<DriverFactory> */
    use HasFactory;

    protected $fillable = [
        'employee_no',
        'name',
        'phone',
        'email',
        'license_number',
        'license_class',
        'license_expires_at',
        'availability_status',
        'years_experience',
        'address',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'license_expires_at' => 'date',
            'years_experience' => 'integer',
        ];
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(DriverAssignment::class);
    }
}
