@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">Dashboard</h1>
    <span class="badge text-bg-primary">{{ auth()->user()->role }}</span>
</div>
<div class="row g-3 mb-4">
    @foreach ($stats as $label => $value)
        <div class="col-md">
            <div class="card metric"><div class="card-body">
                <div class="text-muted text-capitalize">{{ str_replace('_', ' ', $label) }}</div>
                <div class="h3 mb-0">{{ is_numeric($value) ? number_format($value, 2) : $value }}</div>
            </div></div>
        </div>
    @endforeach
</div>
<div class="row g-3">
    <div class="col-lg-6"><div class="card"><div class="card-body"><h2 class="h5">Vehicle Utilization</h2><canvas id="vehiclesChart"></canvas></div></div></div>
    <div class="col-lg-6"><div class="card"><div class="card-body"><h2 class="h5">Driver Summary</h2><canvas id="driversChart"></canvas></div></div></div>
</div>
<div class="card mt-4">
    <div class="card-body">
        <h2 class="h5">Recent Schedules</h2>
        <div class="table-responsive">
            <table class="table table-sm">
                <thead><tr><th>Date</th><th>Route</th><th>Driver</th><th>Vehicle</th><th>Status</th></tr></thead>
                <tbody>
                @forelse ($schedules as $schedule)
                    <tr><td>{{ $schedule->service_date->format('Y-m-d') }}</td><td>{{ $schedule->route->name }}</td><td>{{ $schedule->driver->name }}</td><td>{{ $schedule->vehicle->fleet_no }}</td><td>{{ $schedule->status }}</td></tr>
                @empty
                    <tr><td colspan="5" class="text-muted">No schedules yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const chart = (id, values) => new Chart(document.getElementById(id), {type: 'doughnut', data: {labels: Object.keys(values), datasets: [{data: Object.values(values), backgroundColor: ['#0d6efd', '#198754', '#ffc107', '#dc3545']}]}});
chart('vehiclesChart', @json($vehicleUtilization));
chart('driversChart', @json($driverSummary));
</script>
@endpush
