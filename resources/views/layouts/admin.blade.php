<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') | Paradise Textiles Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="bg-light">

<div class="d-flex" id="wrapper">

    <!-- Sidebar -->
    <nav id="sidebar" class="bg-dark text-white d-flex flex-column" style="min-width:240px;min-height:100vh;">
        <div class="p-3 border-bottom border-secondary">
            <a href="{{ route('admin.dashboard') }}" class="text-white text-decoration-none">
                <h5 class="mb-0"><i class="bi bi-stars text-warning"></i> PT Admin</h5>
            </a>
            <small class="text-muted">{{ auth()->user()->name }}</small>
        </div>

        <ul class="nav flex-column p-2 flex-grow-1">
            <li class="nav-item">
                <a href="{{ route('admin.dashboard') }}" class="nav-link text-white {{ request()->routeIs('admin.dashboard') ? 'active bg-warning text-dark rounded' : '' }}">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item mt-1">
                <a href="{{ route('admin.products.index') }}" class="nav-link text-white {{ request()->routeIs('admin.products.*') ? 'active bg-warning text-dark rounded' : '' }}">
                    <i class="bi bi-box-seam me-2"></i> Products
                </a>
            </li>
            <li class="nav-item mt-1">
                <a href="{{ route('admin.categories.index') }}" class="nav-link text-white {{ request()->routeIs('admin.categories.*') ? 'active bg-warning text-dark rounded' : '' }}">
                    <i class="bi bi-tags me-2"></i> Categories
                </a>
            </li>
            <li class="nav-item mt-1">
                <a href="{{ route('admin.orders.index') }}" class="nav-link text-white {{ request()->routeIs('admin.orders.*') ? 'active bg-warning text-dark rounded' : '' }}">
                    <i class="bi bi-receipt me-2"></i> Orders
                </a>
            </li>
            <li class="nav-item mt-1">
                <a href="{{ route('admin.services.index') }}" class="nav-link text-white {{ request()->routeIs('admin.services.*') ? 'active bg-warning text-dark rounded' : '' }}">
                    <i class="bi bi-headset me-2"></i> Service Requests
                </a>
            </li>
        </ul>

        <div class="p-3 border-top border-secondary">
            <a href="{{ route('home') }}" class="btn btn-outline-light btn-sm w-100 mb-2">
                <i class="bi bi-shop me-1"></i> View Store
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-outline-danger btn-sm w-100">
                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                </button>
            </form>
        </div>
    </nav>

    <!-- Page Content -->
    <div class="flex-grow-1">
        <!-- Top bar -->
        <div class="bg-white border-bottom px-4 py-2 d-flex align-items-center justify-content-between shadow-sm">
            <h6 class="mb-0 text-muted">@yield('page_title', 'Dashboard')</h6>
            <small class="text-muted">{{ now()->format('D, d M Y') }}</small>
        </div>

        <!-- Alerts -->
        <div class="px-4 pt-3">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-triangle me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
        </div>

        <!-- Main Content -->
        <div class="p-4">
            @yield('content')
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
