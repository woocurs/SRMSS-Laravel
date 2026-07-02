@extends('layouts.app')
@section('content')
<h1 class="h3">{{ $driver->exists ? 'Edit' : 'Add' }} Driver</h1>
<form method="post" action="{{ $driver->exists ? route('drivers.update',$driver) : route('drivers.store') }}" class="card card-body">
@csrf @if($driver->exists) @method('put') @endif
<div class="row g-3">
@foreach(['employee_no'=>'Employee No','name'=>'Name','phone'=>'Phone','email'=>'Email','license_number'=>'License No','license_class'=>'License Class','license_expires_at'=>'License Expiry','years_experience'=>'Experience Years'] as $field=>$label)
<div class="col-md-6"><label class="form-label">{{ $label }}</label><input name="{{ $field }}" value="{{ old($field,$driver->$field instanceof \Carbon\Carbon ? $driver->$field->format('Y-m-d') : $driver->$field) }}" class="form-control @error($field) is-invalid @enderror" @if($field==='license_expires_at') type="date" @endif>@error($field)<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
@endforeach
<div class="col-md-6"><label class="form-label">Status</label><select name="availability_status" class="form-select">@foreach(['available','assigned','on_leave','suspended'] as $status)<option @selected(old('availability_status',$driver->availability_status)===$status)>{{ $status }}</option>@endforeach</select></div>
<div class="col-12"><label class="form-label">Address</label><textarea name="address" class="form-control">{{ old('address',$driver->address) }}</textarea></div>
<div class="col-12"><label class="form-label">Notes</label><textarea name="notes" class="form-control">{{ old('notes',$driver->notes) }}</textarea></div>
</div><button class="btn btn-primary mt-3">Save</button></form>
@endsection
