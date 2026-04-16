@extends('layouts.app')

@section('title', 'Shopping Cart')

@section('content')
<div class="container py-4">
    <h2 class="fw-bold mb-4"><i class="bi bi-cart3 me-2"></i>Shopping Cart</h2>

    @if(empty($items))
        <div class="text-center py-5">
            <i class="bi bi-cart-x fs-1 text-muted"></i>
            <h4 class="text-muted mt-3">Your cart is empty</h4>
            <p class="text-muted">Discover our beautiful textile collection and add items to your cart.</p>
            <a href="{{ route('products.index') }}" class="btn btn-warning btn-lg mt-2">
                <i class="bi bi-bag me-2"></i>Start Shopping
            </a>
        </div>
    @else
    <div class="row g-4">
        <!-- Cart Items -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Subtotal</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody id="cart-table-body">
                                @foreach($items as $item)
                                <tr id="cart-row-{{ $item['product']->id }}">
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            @if($item['product']->thumbnail)
                                                <img src="{{ asset('storage/' . $item['product']->thumbnail) }}"
                                                     alt="{{ $item['product']->name }}"
                                                     class="rounded" style="width:60px;height:60px;object-fit:cover;">
                                            @endif
                                            <div>
                                                <a href="{{ route('products.show', $item['product']->slug) }}" class="text-dark text-decoration-none fw-semibold">
                                                    {{ $item['product']->name }}
                                                </a>
                                                <p class="mb-0 text-muted small">{{ $item['product']->category->name }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>৳{{ number_format($item['product']->current_price, 0) }}</td>
                                    <td style="width:140px;">
                                        <div class="input-group input-group-sm">
                                            <button class="btn btn-outline-secondary qty-btn" data-action="minus"
                                                    data-product-id="{{ $item['product']->id }}">−</button>
                                            <input type="number" class="form-control text-center qty-input"
                                                   value="{{ $item['quantity'] }}" min="1" max="{{ $item['product']->stock_quantity }}"
                                                   data-product-id="{{ $item['product']->id }}">
                                            <button class="btn btn-outline-secondary qty-btn" data-action="plus"
                                                    data-product-id="{{ $item['product']->id }}">+</button>
                                        </div>
                                    </td>
                                    <td id="subtotal-{{ $item['product']->id }}">৳{{ number_format($item['subtotal'], 0) }}</td>
                                    <td>
                                        <button class="btn btn-outline-danger btn-sm remove-item"
                                                data-product-id="{{ $item['product']->id }}">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-transparent d-flex justify-content-between">
                    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i> Continue Shopping
                    </a>
                    <button class="btn btn-outline-danger btn-sm" id="clear-cart">
                        <i class="bi bi-trash me-1"></i> Clear Cart
                    </button>
                </div>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Order Summary</h5>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal</span>
                        <span id="cart-total">৳{{ number_format($total, 0) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2 text-muted small">
                        <span>Shipping</span>
                        <span>{{ $total >= 2000 ? 'Free' : '৳100' }}</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between fw-bold fs-5 mb-3">
                        <span>Total</span>
                        <span class="text-warning" id="final-total">৳{{ number_format($total >= 2000 ? $total : $total + 100, 0) }}</span>
                    </div>
                    @auth
                        <a href="{{ route('checkout') }}" class="btn btn-warning btn-lg w-100 fw-semibold">
                            <i class="bi bi-credit-card me-2"></i>Proceed to Checkout
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-warning btn-lg w-100 fw-semibold">
                            <i class="bi bi-lock me-2"></i>Login to Checkout
                        </a>
                        <p class="text-center text-muted small mt-2">
                            <a href="{{ route('register') }}">Create an account</a> to continue.
                        </p>
                    @endauth
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/cart.js') }}"></script>
@endpush
