@extends('layouts.app')
@section('content')
<h1 class="h3">Fuel Log</h1><div class="card card-body">{{ $fuelLog->vehicle->fleet_no }} - {{ $fuelLog->liters }} liters - {{ number_format($fuelLog->total_cost,2) }}</div>
@endsection
