<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreScheduleRequest;
use App\Models\Driver;
use App\Models\DriverAssignment;
use App\Models\Schedule;
use App\Models\TransportRoute;
use App\Models\Vehicle;
use App\Services\ScheduleConflictService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function __construct(private readonly ScheduleConflictService $conflicts) {}

    public function index(): View
    {
        return view('schedules.index', [
            'schedules' => Schedule::with(['route', 'driver', 'vehicle'])
                ->when(request('date'), fn ($query, $date) => $query->whereDate('service_date', $date))
                ->latest('service_date')
                ->paginate(10)
                ->withQueryString(),
        ]);
    }

    public function create(): View
    {
        return $this->form(new Schedule);
    }

    public function store(StoreScheduleRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($this->conflicts->hasConflict($data)) {
            return back()->withErrors(['service_date' => 'Driver or vehicle has an overlapping schedule.'])->withInput();
        }

        $schedule = Schedule::create($data);
        DriverAssignment::create([
            'driver_id' => $schedule->driver_id,
            'vehicle_id' => $schedule->vehicle_id,
            'transport_route_id' => $schedule->transport_route_id,
            'schedule_id' => $schedule->id,
            'assigned_date' => $schedule->service_date,
            'start_time' => $schedule->departure_time,
            'end_time' => $schedule->arrival_time,
            'status' => 'planned',
        ]);

        return redirect()->route('schedules.index')->with('success', 'Schedule created successfully.');
    }

    public function show(Schedule $schedule): View
    {
        return view('schedules.show', ['schedule' => $schedule->load(['route', 'driver', 'vehicle'])]);
    }

    public function edit(Schedule $schedule): View
    {
        return $this->form($schedule);
    }

    public function update(StoreScheduleRequest $request, Schedule $schedule): RedirectResponse
    {
        $data = $request->validated();

        if ($this->conflicts->hasConflict($data, $schedule)) {
            return back()->withErrors(['service_date' => 'Driver or vehicle has an overlapping schedule.'])->withInput();
        }

        $schedule->update($data);

        return redirect()->route('schedules.index')->with('success', 'Schedule updated successfully.');
    }

    public function destroy(Schedule $schedule): RedirectResponse
    {
        $schedule->delete();

        return redirect()->route('schedules.index')->with('success', 'Schedule removed successfully.');
    }

    private function form(Schedule $schedule): View
    {
        return view('schedules.form', [
            'schedule' => $schedule,
            'routes' => TransportRoute::where('status', 'active')->orderBy('name')->get(),
            'drivers' => Driver::orderBy('name')->get(),
            'vehicles' => Vehicle::orderBy('fleet_no')->get(),
        ]);
    }
}
