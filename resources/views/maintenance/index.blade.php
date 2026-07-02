@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between mb-3"><h1 class="h3">Maintenance</h1><a class="btn btn-primary" href="{{ route('maintenance-records.create') }}">Add Record</a></div>
<div class="card"><table class="table mb-0"><thead><tr><th>Date</th><th>Vehicle</th><th>Title</th><th>Type</th><th>Status</th><th></th></tr></thead><tbody>@foreach($records as $record)<tr><td>{{ $record->service_date->format('Y-m-d') }}</td><td>{{ $record->vehicle->fleet_no }}</td><td>{{ $record->title }}</td><td>{{ $record->type }}</td><td>{{ $record->status }}</td><td><a href="{{ route('maintenance-records.edit',$record) }}">Edit</a></td></tr>@endforeach</tbody></table></div>{{ $records->links() }}
@endsection
