<div class="col-6 col-md-4 col-lg-3">
    <div class="card h-100 border-0 shadow-sm product-card">
        <div class="position-relative overflow-hidden" style="height:220px;">
            @if($product->thumbnail)
                <img src="{{ asset('storage/' . $product->thumbnail) }}"
                     alt="{{ $product->name }}"
                     class="card-img-top w-100 h-100 object-fit-cover product-thumb">
            @else
                <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-light text-muted">
                    <i class="bi bi-image fs-1"></i>
                </div>
            @endif
            @if($product->is_on_sale)
                <span class="badge bg-danger position-absolute top-0 start-0 m-2">SALE</span>
            @endif
            @if($product->is_featured)
                <span class="badge bg-warning text-dark position-absolute top-0 end-0 m-2">Featured</span>
            @endif
            <div class="product-overlay d-flex align-items-center justify-content-center gap-2">
                <a href="{{ route('products.show', $product->slug) }}" class="btn btn-light btn-sm rounded-circle p-2" title="View">
                    <i class="bi bi-eye"></i>
                </a>
                <button class="btn btn-warning btn-sm rounded-circle p-2 add-to-cart-btn"
                        data-product-id="{{ $product->id }}" title="Add to Cart">
                    <i class="bi bi-cart-plus"></i>
                </button>
            </div>
        </div>
        <div class="card-body d-flex flex-column">
            <p class="text-muted small mb-1">{{ $product->category->name }}</p>
            <h6 class="card-title mb-2 fw-semibold">
                <a href="{{ route('products.show', $product->slug) }}" class="text-dark text-decoration-none">
                    {{ $product->name }}
                </a>
            </h6>
            <div class="mt-auto d-flex align-items-center justify-content-between">
                <div>
                    @if($product->is_on_sale)
                        <span class="text-danger fw-bold">৳{{ number_format($product->sale_price, 0) }}</span>
                        <span class="text-muted text-decoration-line-through small ms-1">৳{{ number_format($product->price, 0) }}</span>
                    @else
                        <span class="fw-bold">৳{{ number_format($product->price, 0) }}</span>
                    @endif
                </div>
                @if($product->stock_quantity > 0)
                    <span class="badge bg-success-subtle text-success small">In Stock</span>
                @else
                    <span class="badge bg-danger-subtle text-danger small">Out of Stock</span>
                @endif
            </div>
        </div>
        <div class="card-footer bg-transparent border-0 pt-0 pb-3">
            <a href="{{ route('products.show', $product->slug) }}" class="btn btn-outline-dark btn-sm w-100">
                View Details
            </a>
        </div>
    </div>
</div>
