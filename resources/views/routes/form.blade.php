@extends('layouts.app')
@section('content')
<h1 class="h3">{{ $transportRoute->exists ? 'Edit' : 'Add' }} Route</h1>
<form method="post" action="{{ $transportRoute->exists ? route('transport-routes.update',$transportRoute) : route('transport-routes.store') }}" class="card card-body">
@csrf @if($transportRoute->exists) @method('put') @endif
<div class="row g-3">
@foreach(['route_code','name','origin','destination','distance_km','estimated_duration_minutes','google_maps_url'] as $field)<div class="col-md-6"><label class="form-label">{{ str_replace('_',' ',ucfirst($field)) }}</label><input name="{{ $field }}" value="{{ old($field,$transportRoute->$field) }}" class="form-control"></div>@endforeach
<div class="col-md-6"><label class="form-label">Status</label><select name="status" class="form-select">@foreach(['active','inactive','temporary_closed'] as $status)<option @selected(old('status',$transportRoute->status)===$status)>{{ $status }}</option>@endforeach</select></div>
<div class="col-12"><label class="form-label">Stops</label>@for($i=0;$i<5;$i)<div class="row g-2 mb-2"><div class="col"><input name="stops[{{ $i }}][name]" value="{{ old("stops.$i.name", optional($transportRoute->stops[$i] ?? null)->name) }}" class="form-control" placeholder="Stop name"></div><div class="col"><input name="stops[{{ $i }}][distance_from_origin_km]" value="{{ old("stops.$i.distance_from_origin_km", optional($transportRoute->stops[$i] ?? null)->distance_from_origin_km) }}" class="form-control" placeholder="Km from origin"></div></div>@endfor</div>
<div class="col-12"><textarea name="notes" class="form-control" placeholder="Notes">{{ old('notes',$transportRoute->notes) }}</textarea></div>
</div><button class="btn btn-primary mt-3">Save</button></form>
@endsection
