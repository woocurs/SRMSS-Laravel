@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between mb-3"><h1 class="h3">Routes</h1><a class="btn btn-primary" href="{{ route('transport-routes.create') }}">Add Route</a></div>
<form class="mb-3"><input name="search" value="{{ request('search') }}" class="form-control" placeholder="Search routes"></form>
<div class="card"><table class="table mb-0"><thead><tr><th>Code</th><th>Name</th><th>Distance</th><th>Stops</th><th>Status</th><th></th></tr></thead><tbody>@foreach($routes as $route)<tr><td>{{ $route->route_code }}</td><td>{{ $route->name }}</td><td>{{ $route->distance_km }} km</td><td>{{ $route->stops_count }}</td><td>{{ $route->status }}</td><td><a href="{{ route('transport-routes.show',$route) }}">View</a> <a href="{{ route('transport-routes.edit',$route) }}">Edit</a></td></tr>@endforeach</tbody></table></div>{{ $routes->links() }}
@endsection
