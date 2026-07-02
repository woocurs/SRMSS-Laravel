@extends('layouts.app')
@section('content')
<h1 class="h3">{{ $fuelLog->exists ? 'Edit' : 'Add' }} Fuel Log</h1>
<form method="post" action="{{ $fuelLog->exists ? route('fuel-logs.update',$fuelLog) : route('fuel-logs.store') }}" class="card card-body">
@csrf @if($fuelLog->exists) @method('put') @endif
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Vehicle</label><select name="vehicle_id" class="form-select">@foreach($vehicles as $vehicle)<option value="{{ $vehicle->id }}" @selected(old('vehicle_id',$fuelLog->vehicle_id)==$vehicle->id)>{{ $vehicle->fleet_no }}</option>@endforeach</select></div>
@foreach(['fuel_date'=>'date','liters'=>'text','cost_per_liter'=>'text','odometer_km'=>'text','station'=>'text'] as $field=>$type)<div class="col-md-6"><label class="form-label">{{ str_replace('_',' ',ucfirst($field)) }}</label><input type="{{ $type }}" name="{{ $field }}" value="{{ old($field,$fuelLog->$field instanceof \Carbon\Carbon ? $fuelLog->$field->format('Y-m-d') : $fuelLog->$field) }}" class="form-control"></div>@endforeach
<div class="col-12"><textarea name="notes" class="form-control" placeholder="Notes">{{ old('notes',$fuelLog->notes) }}</textarea></div>
</div><button class="btn btn-primary mt-3">Save</button></form>
@endsection
