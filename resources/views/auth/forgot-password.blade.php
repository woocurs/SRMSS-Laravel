@extends('layouts.app')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h1 class="h4">Forgot Password</h1>
                <p class="text-muted">Password reset mail can be enabled by configuring Laravel mail settings and password broker routes.</p>
                <a href="{{ route('login') }}" class="btn btn-secondary">Back to login</a>
            </div>
        </div>
    </div>
</div>
@endsection
