@extends('layouts.app')
@section('content')
<h1 class="h3">Schedule {{ $schedule->service_date->format('Y-m-d') }}</h1>
<div class="card card-body"><p>{{ $schedule->route->name }} with {{ $schedule->driver->name }} and {{ $schedule->vehicle->fleet_no }}</p><p>{{ $schedule->departure_time }} to {{ $schedule->arrival_time }}</p></div>
@endsection
