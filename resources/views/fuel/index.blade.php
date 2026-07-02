@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between mb-3"><h1 class="h3">Fuel Logs</h1><a class="btn btn-primary" href="{{ route('fuel-logs.create') }}">Add Fuel Log</a></div>
<div class="card"><table class="table mb-0"><thead><tr><th>Date</th><th>Vehicle</th><th>Liters</th><th>Cost</th><th></th></tr></thead><tbody>@foreach($fuelLogs as $log)<tr><td>{{ $log->fuel_date->format('Y-m-d') }}</td><td>{{ $log->vehicle->fleet_no }}</td><td>{{ $log->liters }}</td><td>{{ number_format($log->total_cost,2) }}</td><td><a href="{{ route('fuel-logs.edit',$log) }}">Edit</a></td></tr>@endforeach</tbody></table></div>{{ $fuelLogs->links() }}
@endsection
