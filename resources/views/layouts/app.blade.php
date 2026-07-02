<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SRMSS')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { background: #f4f6f8; }
        .sidebar { min-height: 100vh; background: #17202a; }
        .sidebar a { color: #d8dee6; text-decoration: none; display: block; padding: .7rem 1rem; border-radius: .35rem; }
        .sidebar a:hover, .sidebar .active { background: #253547; color: #fff; }
        .metric { border-left: 4px solid #0d6efd; }
        .table td, .table th { vertical-align: middle; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        @auth
            <aside class="col-md-3 col-lg-2 sidebar p-3">
                <h1 class="h5 text-white mb-4">SRMSS Depot</h1>
                <nav class="d-grid gap-1">
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                    <a href="{{ route('drivers.index') }}">Drivers</a>
                    <a href="{{ route('vehicles.index') }}">Vehicles</a>
                    <a href="{{ route('transport-routes.index') }}">Routes</a>
                    <a href="{{ route('schedules.index') }}">Schedules</a>
                    <a href="{{ route('fuel-logs.index') }}">Fuel</a>
                    <a href="{{ route('maintenance-records.index') }}">Maintenance</a>
                    <a href="{{ route('reports.index') }}">Reports</a>
                </nav>
                <form method="post" action="{{ route('logout') }}" class="mt-4">
                    @csrf
                    <button class="btn btn-outline-light btn-sm w-100">Logout</button>
                </form>
            </aside>
        @endauth
        <main class="@auth col-md-9 col-lg-10 @else col-12 @endauth p-4">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Please review the highlighted fields.</strong>
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
