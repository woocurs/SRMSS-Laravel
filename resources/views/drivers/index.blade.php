@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between mb-3"><h1 class="h3">Drivers</h1><a class="btn btn-primary" href="{{ route('drivers.create') }}">Add Driver</a></div>
<form class="mb-3"><input name="search" value="{{ request('search') }}" class="form-control" placeholder="Search drivers"></form>
<div class="card"><div class="table-responsive"><table class="table mb-0">
<thead><tr><th>Employee</th><th>Name</th><th>License</th><th>Available</th><th></th></tr></thead><tbody>
@forelse($drivers as $driver)<tr><td>{{ $driver->employee_no }}</td><td>{{ $driver->name }}</td><td>{{ $driver->license_number }}</td><td>{{ $driver->availability_status }}</td><td class="text-end"><a href="{{ route('drivers.show',$driver) }}" class="btn btn-sm btn-outline-secondary">View</a> <a href="{{ route('drivers.edit',$driver) }}" class="btn btn-sm btn-outline-primary">Edit</a></td></tr>
@empty<tr><td colspan="5" class="text-muted">No drivers found.</td></tr>@endforelse
</tbody></table></div></div>{{ $drivers->links() }}
@endsection
