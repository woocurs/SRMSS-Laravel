<?php

namespace App\Services;

use App\Models\Schedule;
use Illuminate\Database\Eloquent\Builder;

class ScheduleConflictService
{
    /**
     * Detect same-day overlap for either the selected driver or vehicle.
     */
    public function hasConflict(array $data, ?Schedule $ignore = null): bool
    {
        $departure = strlen($data['departure_time']) === 5 ? $data['departure_time'].':00' : $data['departure_time'];
        $arrival = strlen($data['arrival_time']) === 5 ? $data['arrival_time'].':00' : $data['arrival_time'];

        return Schedule::query()
            ->when($ignore, fn (Builder $query) => $query->whereKeyNot($ignore->getKey()))
            ->whereDate('service_date', $data['service_date'])
            ->where(function (Builder $query) use ($data): void {
                $query->where('driver_id', $data['driver_id'])
                    ->orWhere('vehicle_id', $data['vehicle_id']);
            })
            ->where('status', '!=', 'cancelled')
            ->where('departure_time', '<', $arrival)
            ->where('arrival_time', '>', $departure)
            ->exists();
    }
}
