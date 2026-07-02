@extends('layouts.app')
@section('content')
<h1 class="h3">{{ $schedule->exists ? 'Edit' : 'Add' }} Schedule</h1>
<form method="post" action="{{ $schedule->exists ? route('schedules.update',$schedule) : route('schedules.store') }}" class="card card-body">
@csrf @if($schedule->exists) @method('put') @endif
<div class="row g-3">
<div class="col-md-4"><label class="form-label">Route</label><select name="transport_route_id" class="form-select">@foreach($routes as $route)<option value="{{ $route->id }}" @selected(old('transport_route_id',$schedule->transport_route_id)==$route->id)>{{ $route->name }}</option>@endforeach</select></div>
<div class="col-md-4"><label class="form-label">Driver</label><select name="driver_id" class="form-select">@foreach($drivers as $driver)<option value="{{ $driver->id }}" @selected(old('driver_id',$schedule->driver_id)==$driver->id)>{{ $driver->name }}</option>@endforeach</select></div>
<div class="col-md-4"><label class="form-label">Vehicle</label><select name="vehicle_id" class="form-select">@foreach($vehicles as $vehicle)<option value="{{ $vehicle->id }}" @selected(old('vehicle_id',$schedule->vehicle_id)==$vehicle->id)>{{ $vehicle->fleet_no }}</option>@endforeach</select></div>
<div class="col-md-4"><label class="form-label">Date</label><input type="date" name="service_date" value="{{ old('service_date',$schedule->service_date?->format('Y-m-d')) }}" class="form-control"></div>
<div class="col-md-4"><label class="form-label">Departure</label><input type="time" name="departure_time" value="{{ old('departure_time',$schedule->departure_time) }}" class="form-control"></div>
<div class="col-md-4"><label class="form-label">Arrival</label><input type="time" name="arrival_time" value="{{ old('arrival_time',$schedule->arrival_time) }}" class="form-control"></div>
<div class="col-md-6"><label class="form-label">Frequency</label><select name="frequency" class="form-select">@foreach(['daily','weekly','monthly'] as $v)<option @selected(old('frequency',$schedule->frequency)===$v)>{{ $v }}</option>@endforeach</select></div>
<div class="col-md-6"><label class="form-label">Status</label><select name="status" class="form-select">@foreach(['scheduled','in_progress','completed','cancelled'] as $v)<option @selected(old('status',$schedule->status)===$v)>{{ $v }}</option>@endforeach</select></div>
<div class="col-12"><textarea name="notes" class="form-control" placeholder="Notes">{{ old('notes',$schedule->notes) }}</textarea></div>
</div><button class="btn btn-primary mt-3">Save</button></form>
@endsection
