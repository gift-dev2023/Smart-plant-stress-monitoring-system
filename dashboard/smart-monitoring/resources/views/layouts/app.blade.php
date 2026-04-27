<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Smart Plant Monitoring') }}</title>

    <!-- Fonts -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap">

    <!-- Styles -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="{{ Vite::asset('resources/css/app.css') }}" rel="stylesheet">

    <!-- Custom Styles for Dashboard -->
    <style>
        :root {
            --primary-color: #4e73df;
            --success-color: #1cc88a;
            --info-color: #36b9cc;
            --warning-color: #f6c23e;
            --danger-color: #e74a3b;
        }

        body {
            background-color: #ffffff;
            font-family: 'Nunito', sans-serif;
        }

        .border-left-primary {
            border-left: 0.25rem solid var(--primary-color) !important;
        }

        .border-left-success {
            border-left: 0.25rem solid var(--success-color) !important;
        }

        .border-left-info {
            border-left: 0.25rem solid var(--info-color) !important;
        }

        .border-left-warning {
            border-left: 0.25rem solid var(--warning-color) !important;
        }

        .border-left-danger {
            border-left: 0.25rem solid var(--danger-color) !important;
        }

        .badge-primary { background-color: var(--primary-color); }
        .badge-success { background-color: var(--success-color); }
        .badge-info { background-color: var(--info-color); }
        .badge-warning { background-color: var(--warning-color); }
        .badge-danger { background-color: var(--danger-color); }

        .card {
            border: 1px solid #e3e6f0;
            border-radius: 0.35rem;
            background-color: #ffffff;
        }

        .sidebar {
            min-height: 100vh;
            background-color: #ffffff;
        }

        .navbar-nav .nav-item .nav-link {
            color: #858796;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: #4e73df;
            background-color: #eaecf4;
        }

        .navbar {
            background-color: #ffffff;
            border-bottom: 1px solid #e3e6f0;
        }

        .navbar-brand {
            color: #4e73df;
            font-weight: 700;
        }

        .sidebar .sidebar-brand {
            color: #4e73df;
            font-weight: 700;
            padding: 1.5rem 1rem;
            border-bottom: 1px solid #e3e6f0;
        }

        #sidebar-wrapper {
            min-height: 100vh;
            margin-left: -15rem;
            transition: margin 0.25s ease-out;
            background-color: #ffffff;
            border-right: 1px solid #e3e6f0;
        }

        .text-xs {
            font-size: 0.7rem;
        }

        .text-gray-300 {
            color: #e3e6f0 !important;
        }

        .text-gray-400 {
            color: #858796 !important;
        }

        .text-gray-500 {
            color: #6e707e !important;
        }

        .text-gray-600 {
            color: #5a5c69 !important;
        }

        .text-gray-700 {
            color: #3a3b45 !important;
        }

        .text-gray-800 {
            color: #2e2e2e !important;
        }

        .text-gray-900 {
            color: #161616 !important;
        }

        .font-weight-bold {
            font-weight: 700 !important;
        }

        .shadow {
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15) !important;
        }

        .dropdown-menu {
            border: none;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        }

        .animated--fade-in {
            animation: fade-in 0.3s;
        }

        @keyframes fade-in {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .status-indicator {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            display: inline-block;
        }

        .status-healthy { background-color: var(--success-color); }
        .status-water_stress { background-color: var(--info-color); }
        .status-nutrient_stress { background-color: var(--warning-color); }
        .status-temperature_stress { background-color: var(--danger-color); }
    </style>
</head>
<body>
    <div id="app">
        <div class="d-flex">
            <!-- Sidebar -->
            <div class="sidebar col-md-3 col-lg-2 d-md-block bg-dark sidebar collapse">
                <div class="sidebar-sticky pt-3">
                    <div class="sidebar-brand text-center">
                        <i class="fas fa-leaf mr-2"></i>
                        Smart Plant Monitor
                    </div>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('dashboard*') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                                <i class="fas fa-tachometer-alt mr-2"></i>
                                Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('plants.*') ? 'active' : '' }}" href="{{ route('plants.index') }}">
                                <i class="fas fa-leaf mr-2"></i>
                                Plants
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('alerts.*') ? 'active' : '' }}" href="{{ route('alerts.index') }}">
                                <i class="fas fa-bell mr-2"></i>
                                Alerts
                                                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">
                                <i class="fas fa-chart-line mr-2"></i>
                                Analytics
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">
                                <i class="fas fa-cog mr-2"></i>
                                Settings
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <!-- Top Navigation -->
                <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
                    <div class="container-fluid">
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        
                        <div class="collapse navbar-collapse" id="navbarNav">
                            <ul class="navbar-nav ms-auto">
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                        <i class="fas fa-user-circle mr-2"></i>
                                        {{ Auth::user()->name ?? 'Guest' }}
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-end">
                                        <a class="dropdown-item" href="#">Profile</a>
                                        <a class="dropdown-item" href="#">Settings</a>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item" href="#">About</a>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </nav>

                <!-- Page Content -->
                <main class="py-4">
                    @include('partials.alerts')
                    @yield('content')
                </main>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="{{ Vite::asset('resources/js/app.js') }}"></script>

    @stack('scripts')
</body>
</html>
