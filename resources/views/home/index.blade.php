@extends('layouts.app')

@section('title', 'Home')

@section('content')

<!-- Hero Section -->
<section class="hero-section text-white d-flex align-items-center" style="min-height:520px; background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);">
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <span class="badge bg-warning text-dark mb-3 fs-6 px-3 py-2">New Collection 2025</span>
                <h1 class="display-4 fw-bold mb-3">Discover Premium<br><span class="text-warning">Bangladesh Textiles</span></h1>
                <p class="lead text-light mb-4">From vibrant sarees to exquisite fabrics — experience the finest quality textiles crafted with tradition and love.</p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="{{ route('products.index') }}" class="btn btn-warning btn-lg px-4 fw-semibold">
                        <i class="bi bi-bag me-2"></i>Shop Now
                    </a>
                    <a href="{{ route('products.index') }}?category=sarees" class="btn btn-outline-light btn-lg px-4">
                        Explore Sarees
                    </a>
                </div>
            </div>
            <div class="col-lg-6 text-center mt-4 mt-lg-0">
                <img src="{{ asset('images/hero-textile.svg') }}" alt="Paradise Textiles" class="img-fluid" style="max-height:360px;" onerror="this.style.display='none'">
                <div class="d-flex justify-content-center gap-4 mt-4">
                    <div class="text-center">
                        <h3 class="text-warning fw-bold mb-0">500+</h3>
                        <small>Products</small>
                    </div>
                    <div class="text-center">
                        <h3 class="text-warning fw-bold mb-0">1000+</h3>
                        <small>Happy Customers</small>
                    </div>
                    <div class="text-center">
                        <h3 class="text-warning fw-bold mb-0">10+</h3>
                        <small>Years Experience</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Bar -->
<section class="bg-warning py-3">
    <div class="container">
        <div class="row text-center g-3">
            <div class="col-6 col-md-3">
                <i class="bi bi-truck fs-4"></i>
                <p class="mb-0 small fw-semibold">Free Delivery</p>
                <p class="mb-0 x-small text-dark-50">On orders over ৳2000</p>
            </div>
            <div class="col-6 col-md-3">
                <i class="bi bi-shield-check fs-4"></i>
                <p class="mb-0 small fw-semibold">100% Authentic</p>
                <p class="mb-0 x-small">Genuine products</p>
            </div>
            <div class="col-6 col-md-3">
                <i class="bi bi-arrow-return-left fs-4"></i>
                <p class="mb-0 small fw-semibold">Easy Returns</p>
                <p class="mb-0 x-small">7-day return policy</p>
            </div>
            <div class="col-6 col-md-3">
                <i class="bi bi-headset fs-4"></i>
                <p class="mb-0 small fw-semibold">24/7 Support</p>
                <p class="mb-0 x-small">Always here to help</p>
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
@if($categories->count())
<section class="py-5">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="fw-bold">Shop by Category</h2>
            <p class="text-muted">Find exactly what you're looking for</p>
        </div>
        <div class="row g-3">
            @foreach($categories as $cat)
            <div class="col-6 col-md-4 col-lg-2">
                <a href="{{ route('products.index', ['category' => $cat->slug]) }}" class="text-decoration-none">
                    <div class="card border-0 shadow-sm text-center p-3 h-100 category-card">
                        <div class="category-icon mb-2">
                            <i class="bi bi-grid fs-2 text-warning"></i>
                        </div>
                        <h6 class="mb-0 text-dark">{{ $cat->name }}</h6>
                        <small class="text-muted">{{ $cat->products_count }} items</small>
                    </div>
                </a>
            </div>
            @endforeach
            <div class="col-6 col-md-4 col-lg-2">
                <a href="{{ route('products.index') }}" class="text-decoration-none">
                    <div class="card border-0 shadow-sm text-center p-3 h-100 category-card bg-dark text-white">
                        <div class="category-icon mb-2">
                            <i class="bi bi-grid-3x3-gap fs-2 text-warning"></i>
                        </div>
                        <h6 class="mb-0">All Products</h6>
                        <small class="opacity-75">View all</small>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>
@endif

<!-- Featured Products -->
@if($featuredProducts->count())
<section class="py-5 bg-light">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1">Featured Products</h2>
                <p class="text-muted mb-0">Hand-picked premium items for you</p>
            </div>
            <a href="{{ route('products.index') }}" class="btn btn-outline-dark">View All <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="row g-4">
            @foreach($featuredProducts as $product)
                @include('products.partials.card', ['product' => $product])
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- New Arrivals -->
@if($newArrivals->count())
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1">New Arrivals</h2>
                <p class="text-muted mb-0">Fresh additions to our collection</p>
            </div>
            <a href="{{ route('products.index') }}?sort=latest" class="btn btn-outline-dark">View All <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="row g-4">
            @foreach($newArrivals as $product)
                @include('products.partials.card', ['product' => $product])
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- CTA Banner -->
<section class="py-5 bg-dark text-white">
    <div class="container text-center">
        <h2 class="fw-bold mb-3">Need a Custom Order?</h2>
        <p class="lead text-muted mb-4">We take bulk orders and custom fabric requests. Get in touch with our team today.</p>
        @auth
            <a href="{{ route('services.create') }}" class="btn btn-warning btn-lg px-5">
                <i class="bi bi-send me-2"></i>Submit a Request
            </a>
        @else
            <a href="{{ route('register') }}" class="btn btn-warning btn-lg px-5">
                <i class="bi bi-person-plus me-2"></i>Get Started
            </a>
        @endauth
    </div>
</section>

@endsection
