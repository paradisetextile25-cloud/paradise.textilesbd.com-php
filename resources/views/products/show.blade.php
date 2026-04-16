@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="container py-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Products</a></li>
            <li class="breadcrumb-item"><a href="{{ route('products.index', ['category' => $product->category->slug]) }}">{{ $product->category->name }}</a></li>
            <li class="breadcrumb-item active">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        <!-- Product Images -->
        <div class="col-lg-6">
            @if($product->images->count())
            <div id="productCarousel" class="carousel slide shadow-sm rounded" data-bs-ride="carousel">
                <div class="carousel-inner rounded">
                    @foreach($product->images as $i => $image)
                    <div class="carousel-item {{ $i === 0 ? 'active' : '' }}">
                        <img src="{{ asset('storage/' . $image->image_path) }}"
                             class="d-block w-100 object-fit-cover"
                             style="height:450px;"
                             alt="{{ $product->name }}">
                    </div>
                    @endforeach
                </div>
                @if($product->images->count() > 1)
                <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon bg-dark rounded-circle p-3"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#productCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon bg-dark rounded-circle p-3"></span>
                </button>
                <div class="d-flex gap-2 mt-2 flex-wrap">
                    @foreach($product->images as $i => $image)
                    <img src="{{ asset('storage/' . $image->image_path) }}"
                         class="rounded cursor-pointer border {{ $i === 0 ? 'border-warning' : '' }}"
                         style="width:70px;height:70px;object-fit:cover;"
                         data-bs-target="#productCarousel"
                         data-bs-slide-to="{{ $i }}"
                         onclick="this.closest('.carousel').querySelector('.carousel-inner').querySelectorAll('.carousel-item')[{{ $i }}].classList.add('active')">
                    @endforeach
                </div>
                @endif
            </div>
            @else
            <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height:450px;">
                <i class="bi bi-image fs-1 text-muted"></i>
            </div>
            @endif
        </div>

        <!-- Product Info -->
        <div class="col-lg-6">
            <p class="text-muted mb-1">
                <a href="{{ route('products.index', ['category' => $product->category->slug]) }}" class="text-decoration-none text-muted">
                    <i class="bi bi-tag me-1"></i>{{ $product->category->name }}
                </a>
            </p>
            <h1 class="fw-bold h2 mb-3">{{ $product->name }}</h1>

            <!-- Price -->
            <div class="mb-3">
                @if($product->is_on_sale)
                    <span class="h3 text-danger fw-bold">৳{{ number_format($product->sale_price, 0) }}</span>
                    <span class="h5 text-muted text-decoration-line-through ms-2">৳{{ number_format($product->price, 0) }}</span>
                    <span class="badge bg-danger ms-2">
                        {{ round((($product->price - $product->sale_price) / $product->price) * 100) }}% OFF
                    </span>
                @else
                    <span class="h3 fw-bold">৳{{ number_format($product->price, 0) }}</span>
                @endif
            </div>

            <!-- Stock Status -->
            @if($product->stock_quantity > 0)
                <p class="text-success mb-3"><i class="bi bi-check-circle me-1"></i> In Stock ({{ $product->stock_quantity }} available)</p>
            @else
                <p class="text-danger mb-3"><i class="bi bi-x-circle me-1"></i> Out of Stock</p>
            @endif

            @if($product->sku)
            <p class="text-muted small mb-3">SKU: <code>{{ $product->sku }}</code></p>
            @endif

            <!-- Add to Cart -->
            @if($product->stock_quantity > 0)
            <div class="d-flex gap-3 align-items-center mb-4">
                <div class="input-group" style="width:130px;">
                    <button class="btn btn-outline-secondary" type="button" id="qty-minus">−</button>
                    <input type="number" class="form-control text-center" id="qty-input" value="1" min="1" max="{{ $product->stock_quantity }}">
                    <button class="btn btn-outline-secondary" type="button" id="qty-plus">+</button>
                </div>
                <button class="btn btn-warning btn-lg flex-grow-1 fw-semibold add-to-cart-btn"
                        data-product-id="{{ $product->id }}" id="add-to-cart-main">
                    <i class="bi bi-cart-plus me-2"></i>Add to Cart
                </button>
            </div>
            @endif

            <a href="{{ route('cart.index') }}" class="btn btn-dark btn-lg w-100 mb-3">
                <i class="bi bi-bag me-2"></i>View Cart & Checkout
            </a>

            <!-- Description -->
            @if($product->description)
            <div class="mt-3">
                <h6 class="fw-bold">Description</h6>
                <p class="text-muted">{{ $product->description }}</p>
            </div>
            @endif

            <!-- Share -->
            <div class="mt-3 pt-3 border-top">
                <span class="text-muted small me-3">Share:</span>
                <a href="#" class="text-muted me-2"><i class="bi bi-facebook fs-5"></i></a>
                <a href="#" class="text-muted me-2"><i class="bi bi-twitter-x fs-5"></i></a>
                <a href="#" class="text-muted"><i class="bi bi-whatsapp fs-5 text-success"></i></a>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    @if($related->count())
    <div class="mt-5">
        <h4 class="fw-bold mb-4">You May Also Like</h4>
        <div class="row g-4">
            @foreach($related as $product)
                @include('products.partials.card', ['product' => $product])
            @endforeach
        </div>
    </div>
    @endif
</div>

<!-- Cart feedback toast -->
<div class="position-fixed bottom-0 end-0 p-3" style="z-index:9999">
    <div id="cart-toast" class="toast align-items-center text-bg-success border-0">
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
// Qty controls
const qtyInput = document.getElementById('qty-input');
const maxQty   = {{ $product->stock_quantity }};

document.getElementById('qty-minus')?.addEventListener('click', () => {
    if (parseInt(qtyInput.value) > 1) qtyInput.value = parseInt(qtyInput.value) - 1;
});
document.getElementById('qty-plus')?.addEventListener('click', () => {
    if (parseInt(qtyInput.value) < maxQty) qtyInput.value = parseInt(qtyInput.value) + 1;
});

// Override add-to-cart for main button to use qty
document.getElementById('add-to-cart-main')?.addEventListener('click', async function() {
    const qty = parseInt(qtyInput.value);
    await addToCart({{ $product->id }}, qty, this);
});
</script>
@endpush
