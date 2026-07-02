@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between mb-3"><h1 class="h3">Reports</h1><button onclick="window.print()" class="btn btn-outline-primary">Export PDF</button></div>
<div class="row g-3">
@foreach(['Drivers'=>$driverCount,'Vehicles'=>$vehicleCount,'Fuel Cost'=>$fuelCost,'Completed Schedules'=>$completedSchedules] as $label=>$value)<div class="col-md-3"><div class="card"><div class="card-body"><div class="text-muted">{{ $label }}</div><div class="h3">{{ number_format($value,2) }}</div></div></div></div>@endforeach
</div>
<a href="{{ route('reports.schedules') }}" class="btn btn-secondary mt-3">Schedule Report</a>
@endsection
