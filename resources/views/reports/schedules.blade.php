@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between mb-3"><h1 class="h3">Schedule Report</h1><button onclick="window.print()" class="btn btn-outline-primary">Export PDF</button></div>
<table class="table"><thead><tr><th>Date</th><th>Route</th><th>Driver</th><th>Vehicle</th><th>Status</th></tr></thead><tbody>@foreach($schedules as $schedule)<tr><td>{{ $schedule->service_date->format('Y-m-d') }}</td><td>{{ $schedule->route->name }}</td><td>{{ $schedule->driver->name }}</td><td>{{ $schedule->vehicle->fleet_no }}</td><td>{{ $schedule->status }}</td></tr>@endforeach</tbody></table>
@endsection
