<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDriverRequest;
use App\Models\Driver;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DriverController extends Controller
{
    public function index(): View
    {
        return view('drivers.index', [
            'drivers' => Driver::query()
                ->when(request('search'), fn ($query, $search) => $query
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('employee_no', 'like', "%{$search}%"))
                ->latest()
                ->paginate(10)
                ->withQueryString(),
        ]);
    }

    public function create(): View
    {
        return view('drivers.form', ['driver' => new Driver]);
    }

    public function store(StoreDriverRequest $request): RedirectResponse
    {
        Driver::create($request->validated());

        return redirect()->route('drivers.index')->with('success', 'Driver created successfully.');
    }

    public function show(Driver $driver): View
    {
        return view('drivers.show', ['driver' => $driver->load(['assignments.route', 'assignments.vehicle'])]);
    }

    public function edit(Driver $driver): View
    {
        return view('drivers.form', compact('driver'));
    }

    public function update(StoreDriverRequest $request, Driver $driver): RedirectResponse
    {
        $driver->update($request->validated());

        return redirect()->route('drivers.index')->with('success', 'Driver updated successfully.');
    }

    public function destroy(Driver $driver): RedirectResponse
    {
        $driver->delete();

        return redirect()->route('drivers.index')->with('success', 'Driver removed successfully.');
    }
}
