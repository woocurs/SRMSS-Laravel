<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVehicleRequest;
use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class VehicleController extends Controller
{
    public function index(): View
    {
        return view('vehicles.index', [
            'vehicles' => Vehicle::query()
                ->when(request('search'), fn ($query, $search) => $query
                    ->where('fleet_no', 'like', "%{$search}%")
                    ->orWhere('registration_no', 'like', "%{$search}%"))
                ->latest()
                ->paginate(10)
                ->withQueryString(),
        ]);
    }

    public function create(): View
    {
        return view('vehicles.form', ['vehicle' => new Vehicle]);
    }

    public function store(StoreVehicleRequest $request): RedirectResponse
    {
        Vehicle::create($request->validated());

        return redirect()->route('vehicles.index')->with('success', 'Vehicle created successfully.');
    }

    public function show(Vehicle $vehicle): View
    {
        return view('vehicles.show', ['vehicle' => $vehicle->load(['fuelLogs', 'maintenanceRecords'])]);
    }

    public function edit(Vehicle $vehicle): View
    {
        return view('vehicles.form', compact('vehicle'));
    }

    public function update(StoreVehicleRequest $request, Vehicle $vehicle): RedirectResponse
    {
        $vehicle->update($request->validated());

        return redirect()->route('vehicles.index')->with('success', 'Vehicle updated successfully.');
    }

    public function destroy(Vehicle $vehicle): RedirectResponse
    {
        $vehicle->delete();

        return redirect()->route('vehicles.index')->with('success', 'Vehicle removed successfully.');
    }
}
