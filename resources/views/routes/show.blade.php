@extends('layouts.app')
@section('content')
<h1 class="h3">{{ $transportRoute->name }}</h1>
<div class="card card-body mb-3"><p>{{ $transportRoute->origin }} to {{ $transportRoute->destination }} - {{ $transportRoute->distance_km }} km</p>@if($transportRoute->google_maps_url)<a href="{{ $transportRoute->google_maps_url }}" target="_blank">Open Google Maps</a>@endif</div>
<table class="table"><thead><tr><th>#</th><th>Stop</th><th>Distance</th></tr></thead><tbody>@foreach($transportRoute->stops as $stop)<tr><td>{{ $stop->stop_order }}</td><td>{{ $stop->name }}</td><td>{{ $stop->distance_from_origin_km }} km</td></tr>@endforeach</tbody></table>
@endsection
