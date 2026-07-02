@extends('layouts.app')
@section('content')
<h1 class="h3">{{ $vehicle->fleet_no }}</h1>
<div class="card card-body mb-3"><p>{{ $vehicle->registration_no }} - {{ $vehicle->make }} {{ $vehicle->model }}</p><p>Status: {{ $vehicle->availability_status }}</p></div>
<h2 class="h5">Maintenance History</h2><table class="table"><tbody>@foreach($vehicle->maintenanceRecords as $r)<tr><td>{{ $r->service_date->format('Y-m-d') }}</td><td>{{ $r->title }}</td><td>{{ $r->status }}</td></tr>@endforeach</tbody></table>
@endsection
