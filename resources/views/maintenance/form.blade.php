@extends('layouts.app')
@section('content')
<h1 class="h3">{{ $record->exists ? 'Edit' : 'Add' }} Maintenance Record</h1>
<form method="post" action="{{ $record->exists ? route('maintenance-records.update',$record) : route('maintenance-records.store') }}" class="card card-body">
@csrf @if($record->exists) @method('put') @endif
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Vehicle</label><select name="vehicle_id" class="form-select">@foreach($vehicles as $vehicle)<option value="{{ $vehicle->id }}" @selected(old('vehicle_id',$record->vehicle_id)==$vehicle->id)>{{ $vehicle->fleet_no }}</option>@endforeach</select></div>
<div class="col-md-6"><label class="form-label">Type</label><select name="type" class="form-select">@foreach(['preventive','repair','inspection'] as $v)<option @selected(old('type',$record->type)===$v)>{{ $v }}</option>@endforeach</select></div>
@foreach(['title'=>'text','service_date'=>'date','next_due_date'=>'date','odometer_km'=>'text','cost'=>'text','vendor'=>'text'] as $field=>$type)<div class="col-md-6"><label class="form-label">{{ str_replace('_',' ',ucfirst($field)) }}</label><input type="{{ $type }}" name="{{ $field }}" value="{{ old($field,$record->$field instanceof \Carbon\Carbon ? $record->$field->format('Y-m-d') : $record->$field) }}" class="form-control"></div>@endforeach
<div class="col-md-6"><label class="form-label">Status</label><select name="status" class="form-select">@foreach(['scheduled','completed','cancelled'] as $v)<option @selected(old('status',$record->status)===$v)>{{ $v }}</option>@endforeach</select></div>
<div class="col-12"><textarea name="description" class="form-control" placeholder="Description">{{ old('description',$record->description) }}</textarea></div>
</div><button class="btn btn-primary mt-3">Save</button></form>
@endsection
