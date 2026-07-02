@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between mb-3"><h1 class="h3">Schedules</h1><a class="btn btn-primary" href="{{ route('schedules.create') }}">Add Schedule</a></div>
<form class="mb-3"><input type="date" name="date" value="{{ request('date') }}" class="form-control"></form>
<div class="card"><table class="table mb-0"><thead><tr><th>Date</th><th>Time</th><th>Route</th><th>Driver</th><th>Vehicle</th><th>Status</th><th></th></tr></thead><tbody>@foreach($schedules as $schedule)<tr><td>{{ $schedule->service_date->format('Y-m-d') }}</td><td>{{ $schedule->departure_time }}-{{ $schedule->arrival_time }}</td><td>{{ $schedule->route->name }}</td><td>{{ $schedule->driver->name }}</td><td>{{ $schedule->vehicle->fleet_no }}</td><td>{{ $schedule->status }}</td><td><a href="{{ route('schedules.edit',$schedule) }}">Edit</a></td></tr>@endforeach</tbody></table></div>{{ $schedules->links() }}
@endsection
