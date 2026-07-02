@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between mb-3"><h1 class="h3">Vehicles</h1><a class="btn btn-primary" href="{{ route('vehicles.create') }}">Add Vehicle</a></div>
<form class="mb-3"><input name="search" value="{{ request('search') }}" class="form-control" placeholder="Search vehicles"></form>
<div class="card"><table class="table mb-0"><thead><tr><th>Fleet</th><th>Reg No</th><th>Capacity</th><th>Mileage</th><th>Status</th><th></th></tr></thead><tbody>@foreach($vehicles as $vehicle)<tr><td>{{ $vehicle->fleet_no }}</td><td>{{ $vehicle->registration_no }}</td><td>{{ $vehicle->capacity }}</td><td>{{ $vehicle->mileage_km }}</td><td>{{ $vehicle->availability_status }}</td><td><a href="{{ route('vehicles.show',$vehicle) }}">View</a> <a href="{{ route('vehicles.edit',$vehicle) }}">Edit</a></td></tr>@endforeach</tbody></table></div>{{ $vehicles->links() }}
@endsection
