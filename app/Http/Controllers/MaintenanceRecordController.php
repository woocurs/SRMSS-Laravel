<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMaintenanceRecordRequest;
use App\Models\MaintenanceRecord;
use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MaintenanceRecordController extends Controller
{
    public function index(): View
    {
        return view('maintenance.index', [
            'records' => MaintenanceRecord::with('vehicle')->latest('service_date')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('maintenance.form', ['record' => new MaintenanceRecord, 'vehicles' => Vehicle::orderBy('fleet_no')->get()]);
    }

    public function store(StoreMaintenanceRecordRequest $request): RedirectResponse
    {
        MaintenanceRecord::create($request->validated());

        return redirect()->route('maintenance-records.index')->with('success', 'Maintenance record created successfully.');
    }

    public function show(MaintenanceRecord $maintenanceRecord): View
    {
        return view('maintenance.show', ['record' => $maintenanceRecord->load('vehicle')]);
    }

    public function edit(MaintenanceRecord $maintenanceRecord): View
    {
        return view('maintenance.form', ['record' => $maintenanceRecord, 'vehicles' => Vehicle::orderBy('fleet_no')->get()]);
    }

    public function update(StoreMaintenanceRecordRequest $request, MaintenanceRecord $maintenanceRecord): RedirectResponse
    {
        $maintenanceRecord->update($request->validated());

        return redirect()->route('maintenance-records.index')->with('success', 'Maintenance record updated successfully.');
    }

    public function destroy(MaintenanceRecord $maintenanceRecord): RedirectResponse
    {
        $maintenanceRecord->delete();

        return redirect()->route('maintenance-records.index')->with('success', 'Maintenance record removed successfully.');
    }
}
