<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFuelLogRequest;
use App\Models\FuelLog;
use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FuelLogController extends Controller
{
    public function index(): View
    {
        return view('fuel.index', [
            'fuelLogs' => FuelLog::with('vehicle')->latest('fuel_date')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('fuel.form', ['fuelLog' => new FuelLog, 'vehicles' => Vehicle::orderBy('fleet_no')->get()]);
    }

    public function store(StoreFuelLogRequest $request): RedirectResponse
    {
        FuelLog::create([...$request->validated(), 'recorded_by' => $request->user()->id, 'total_cost' => $request->liters * $request->cost_per_liter]);

        return redirect()->route('fuel-logs.index')->with('success', 'Fuel log created successfully.');
    }

    public function show(FuelLog $fuelLog): View
    {
        return view('fuel.show', ['fuelLog' => $fuelLog->load('vehicle', 'recorder')]);
    }

    public function edit(FuelLog $fuelLog): View
    {
        return view('fuel.form', ['fuelLog' => $fuelLog, 'vehicles' => Vehicle::orderBy('fleet_no')->get()]);
    }

    public function update(StoreFuelLogRequest $request, FuelLog $fuelLog): RedirectResponse
    {
        $fuelLog->update([...$request->validated(), 'total_cost' => $request->liters * $request->cost_per_liter]);

        return redirect()->route('fuel-logs.index')->with('success', 'Fuel log updated successfully.');
    }

    public function destroy(FuelLog $fuelLog): RedirectResponse
    {
        $fuelLog->delete();

        return redirect()->route('fuel-logs.index')->with('success', 'Fuel log removed successfully.');
    }
}
