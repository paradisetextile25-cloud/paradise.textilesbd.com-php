@extends('layouts.app')

@section('title', 'All Products')

@section('content')
<div class="container py-4">
    <div class="row">

        <!-- Sidebar Filters -->
        <div class="col-lg-3 mb-4">
            <div class="card border-0 shadow-sm sticky-top" style="top:80px;">
                <div class="card-body">
                    <h5 class="card-title fw-bold mb-3"><i class="bi bi-funnel me-2"></i>Filters</h5>
                    <form id="filter-form" method="GET" action="{{ route('products.index') }}">

                        <!-- Search -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Search</label>
                            <input type="text" name="search" class="form-control form-control-sm"
                                   placeholder="Product name..." value="{{ request('search') }}">
                        </div>

                        <!-- Category -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Category</label>
                            @foreach($categories as $cat)
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="category"
                                       value="{{ $cat->slug }}" id="cat_{{ $cat->id }}"
                                       {{ request('category') === $cat->slug ? 'checked' : '' }}>
                                <label class="form-check-label small" for="cat_{{ $cat->id }}">
                                    {{ $cat->name }}
                                </label>
                            </div>
                            @endforeach
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="category" value=""
                                       {{ !request('category') ? 'checked' : '' }}>
                                <label class="form-check-label small">All Categories</label>
                            </div>
                        </div>

                        <!-- Price Range -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Price Range (৳)</label>
                            <div class="row g-2">
                                <div class="col-6">
                                    <input type="number" name="min_price" class="form-control form-control-sm"
                                           placeholder="Min" value="{{ request('min_price') }}" min="0">
                                </div>
                                <div class="col-6">
                                    <input type="number" name="max_price" class="form-control form-control-sm"
                                           placeholder="Max" value="{{ request('max_price') }}" min="0">
                                </div>
                            </div>
                        </div>

                        <!-- Sort -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Sort By</label>
                            <select name="sort" class="form-select form-select-sm">
                                <option value="latest"     {{ request('sort','latest') === 'latest'     ? 'selected' : '' }}>Latest</option>
                                <option value="price_asc"  {{ request('sort') === 'price_asc'  ? 'selected' : '' }}>Price: Low to High</option>
                                <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                                <option value="name"       {{ request('sort') === 'name'       ? 'selected' : '' }}>Name A–Z</option>
                            </select>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-dark btn-sm">Apply Filters</button>
                            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm">Clear All</a>
                        </div>

                    </form>
                </div>
            </div>
        </div>

        <!-- Product Grid -->
        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">
                    Products
                    <span class="badge bg-secondary ms-1">{{ $products->total() }}</span>
                </h5>
            </div>

            <div class="row g-3" id="product-grid">
                @include('products.partials.grid')
            </div>
        </div>

    </div>
</div>

<!-- Toast for cart feedback -->
<div class="position-fixed bottom-0 end-0 p-3" style="z-index:9999">
    <div id="cart-toast" class="toast align-items-center text-bg-success border-0" role="alert">
        <div class="d-flex">
            <div class="toast-body" id="toast-message">Added to cart!</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/cart.js') }}"></script>
<script>
// AJAX filter — reloads product grid without page refresh
document.getElementById('filter-form').addEventListener('change', function() {
    const params = new URLSearchParams(new FormData(this));
    fetch(`{{ route('products.filter') }}?${params}`)
        .then(r => r.text())
        .then(html => {
            document.getElementById('product-grid').innerHTML = html;
        });
});
</script>
@endpush
