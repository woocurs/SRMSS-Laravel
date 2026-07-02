<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTransportRouteRequest;
use App\Models\TransportRoute;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TransportRouteController extends Controller
{
    public function index(): View
    {
        return view('routes.index', [
            'routes' => TransportRoute::withCount('stops')
                ->when(request('search'), fn ($query, $search) => $query
                    ->where('route_code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%"))
                ->latest()
                ->paginate(10)
                ->withQueryString(),
        ]);
    }

    public function create(): View
    {
        return view('routes.form', ['transportRoute' => new TransportRoute]);
    }

    public function store(StoreTransportRouteRequest $request): RedirectResponse
    {
        $route = TransportRoute::create($request->safe()->except('stops'));
        $this->syncStops($route, $request->validated('stops', []));

        return redirect()->route('transport-routes.index')->with('success', 'Route created successfully.');
    }

    public function show(TransportRoute $transportRoute): View
    {
        return view('routes.show', ['transportRoute' => $transportRoute->load('stops')]);
    }

    public function edit(TransportRoute $transportRoute): View
    {
        return view('routes.form', compact('transportRoute'));
    }

    public function update(StoreTransportRouteRequest $request, TransportRoute $transportRoute): RedirectResponse
    {
        $transportRoute->update($request->safe()->except('stops'));
        $this->syncStops($transportRoute, $request->validated('stops', []));

        return redirect()->route('transport-routes.index')->with('success', 'Route updated successfully.');
    }

    public function destroy(TransportRoute $transportRoute): RedirectResponse
    {
        $transportRoute->delete();

        return redirect()->route('transport-routes.index')->with('success', 'Route removed successfully.');
    }

    private function syncStops(TransportRoute $route, array $stops): void
    {
        $route->stops()->delete();

        foreach (array_values(array_filter($stops, fn ($stop) => filled($stop['name'] ?? null))) as $index => $stop) {
            $route->stops()->create([
                'stop_order' => $index + 1,
                'name' => $stop['name'],
                'distance_from_origin_km' => $stop['distance_from_origin_km'] ?? 0,
            ]);
        }
    }
}
