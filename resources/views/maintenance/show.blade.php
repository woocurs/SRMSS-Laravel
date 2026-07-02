@extends('layouts.app')
@section('content')
<h1 class="h3">{{ $record->title }}</h1><div class="card card-body">{{ $record->vehicle->fleet_no }} - {{ $record->type }} - {{ $record->status }}</div>
@endsection
