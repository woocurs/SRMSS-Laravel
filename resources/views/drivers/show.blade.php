@extends('layouts.app')
@section('content')
<h1 class="h3">{{ $driver->name }}</h1>
<div class="card card-body mb-3"><p><strong>License:</strong> {{ $driver->license_number }} expires {{ $driver->license_expires_at->format('Y-m-d') }}</p><p><strong>Status:</strong> {{ $driver->availability_status }}</p></div>
<h2 class="h5">Assignment History</h2>
<table class="table"><thead><tr><th>Date</th><th>Route</th><th>Vehicle</th><th>Status</th></tr></thead><tbody>@foreach($driver->assignments as $assignment)<tr><td>{{ $assignment->assigned_date->format('Y-m-d') }}</td><td>{{ $assignment->route->name }}</td><td>{{ $assignment->vehicle->fleet_no }}</td><td>{{ $assignment->status }}</td></tr>@endforeach</tbody></table>
@endsection
