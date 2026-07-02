@extends('layouts.app')
@section('content')
<h1 class="h3">{{ $vehicle->exists ? 'Edit' : 'Add' }} Vehicle</h1>
<form method="post" action="{{ $vehicle->exists ? route('vehicles.update',$vehicle) : route('vehicles.store') }}" class="card card-body">
@csrf @if($vehicle->exists) @method('put') @endif
<div class="row g-3">
@foreach(['fleet_no','registration_no','make','model','year','capacity','mileage_km','fuel_tank_capacity_liters','last_service_at','next_service_due_at'] as $field)
<div class="col-md-6"><label class="form-label">{{ str_replace('_',' ',ucfirst($field)) }}</label><input name="{{ $field }}" value="{{ old($field,$vehicle->$field instanceof \Carbon\Carbon ? $vehicle->$field->format('Y-m-d') : $vehicle->$field) }}" class="form-control @error($field) is-invalid @enderror" @if(str_contains($field,'_at')) type="date" @endif>@error($field)<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
@endforeach
<div class="col-md-6"><label class="form-label">Fuel Type</label><select name="fuel_type" class="form-select">@foreach(['diesel','petrol','electric','hybrid'] as $v)<option @selected(old('fuel_type',$vehicle->fuel_type)===$v)>{{ $v }}</option>@endforeach</select></div>
<div class="col-md-6"><label class="form-label">Status</label><select name="availability_status" class="form-select">@foreach(['available','assigned','maintenance','inactive'] as $v)<option @selected(old('availability_status',$vehicle->availability_status)===$v)>{{ $v }}</option>@endforeach</select></div>
<div class="col-12"><textarea name="notes" class="form-control" placeholder="Notes">{{ old('notes',$vehicle->notes) }}</textarea></div>
</div><button class="btn btn-primary mt-3">Save</button></form>
@endsection
