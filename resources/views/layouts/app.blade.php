<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Paradise Textiles') | paradise.textilesbd.com</title>
    <meta name="description" content="@yield('meta_description', 'Premium quality textiles, sarees, fabrics and more from Paradise Textiles Bangladesh.')">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow">
    <div class="container">
        <a class="navbar-brand fw-bold fs-4" href="{{ route('home') }}">
            <i class="bi bi-stars text-warning"></i> Paradise Textiles
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">Products</a>
                </li>
                @auth
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('services.create') }}">Service Request</a>
                </li>
                @endauth
            </ul>

            <!-- Search bar -->
            <form class="d-flex me-3" action="{{ route('products.index') }}" method="GET">
                <div class="input-group">
                    <input class="form-control form-control-sm" type="search" name="search"
                           placeholder="Search products..." value="{{ request('search') }}">
                    <button class="btn btn-warning btn-sm" type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </form>

            <!-- Cart Icon -->
            <a href="{{ route('cart.index') }}" class="btn btn-outline-warning btn-sm me-2 position-relative">
                <i class="bi bi-cart3"></i>
                <span class="badge bg-warning text-dark position-absolute top-0 start-100 translate-middle rounded-pill" id="cart-count">
                    {{ array_sum(array_column(session('cart', []), 'quantity')) }}
                </span>
            </a>

            <!-- Auth -->
            @guest
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm me-1">Login</a>
                <a href="{{ route('register') }}" class="btn btn-warning btn-sm">Register</a>
            @else
                <div class="dropdown">
                    <button class="btn btn-outline-light btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle"></i> {{ auth()->user()->name }}
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('account.profile') }}"><i class="bi bi-person me-2"></i>My Profile</a></li>
                        <li><a class="dropdown-item" href="{{ route('account.orders') }}"><i class="bi bi-bag me-2"></i>My Orders</a></li>
                        @if(auth()->user()->isAdmin())
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Admin Panel</a></li>
                        @endif
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i>Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            @endguest
        </div>
    </div>
</nav>

<!-- Flash Messages -->
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show m-0 rounded-0" role="alert">
        <div class="container">
            <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show m-0 rounded-0" role="alert">
        <div class="container">
            <i class="bi bi-exclamation-triangle me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
@endif

<!-- Main Content -->
<main>
    @yield('content')
</main>

<!-- Footer -->
<footer class="bg-dark text-light pt-5 pb-3 mt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <h5 class="fw-bold"><i class="bi bi-stars text-warning"></i> Paradise Textiles</h5>
                <p class="text-muted small">Premium quality textiles, sarees, fabrics and clothing from Bangladesh. Delivering beauty and comfort to your doorstep.</p>
            </div>
            <div class="col-lg-2 col-md-4">
                <h6 class="fw-bold text-warning">Shop</h6>
                <ul class="list-unstyled small">
                    <li><a href="{{ route('products.index') }}" class="text-muted text-decoration-none">All Products</a></li>
                    <li><a href="{{ route('products.index') }}?category=sarees" class="text-muted text-decoration-none">Sarees</a></li>
                    <li><a href="{{ route('products.index') }}?category=fabrics" class="text-muted text-decoration-none">Fabrics</a></li>
                    <li><a href="{{ route('products.index') }}?category=kurtis" class="text-muted text-decoration-none">Kurtis</a></li>
                </ul>
            </div>
            <div class="col-lg-2 col-md-4">
                <h6 class="fw-bold text-warning">Account</h6>
                <ul class="list-unstyled small">
                    @guest
                        <li><a href="{{ route('login') }}" class="text-muted text-decoration-none">Login</a></li>
                        <li><a href="{{ route('register') }}" class="text-muted text-decoration-none">Register</a></li>
                    @else
                        <li><a href="{{ route('account.profile') }}" class="text-muted text-decoration-none">My Profile</a></li>
                        <li><a href="{{ route('account.orders') }}" class="text-muted text-decoration-none">My Orders</a></li>
                    @endguest
                </ul>
            </div>
            <div class="col-lg-4 col-md-4">
                <h6 class="fw-bold text-warning">Contact Us</h6>
                <ul class="list-unstyled small text-muted">
                    <li><i class="bi bi-geo-alt me-2"></i> Dhaka, Bangladesh</li>
                    <li><i class="bi bi-envelope me-2"></i> info@paradise.textilesbd.com</li>
                    <li><i class="bi bi-telephone me-2"></i> +880 17XX-XXXXXX</li>
                </ul>
            </div>
        </div>
        <hr class="border-secondary">
        <div class="text-center text-muted small">
            &copy; {{ date('Y') }} Paradise Textiles Bangladesh. All rights reserved.
        </div>
    </div>
</footer>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Stripe JS -->
<script src="https://js.stripe.com/v3/"></script>
<!-- Custom JS -->
<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
