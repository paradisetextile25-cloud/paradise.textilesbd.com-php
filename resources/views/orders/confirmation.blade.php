@extends('layouts.app')

@section('title', 'Order Confirmed!')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7 text-center">
            <div class="mb-4">
                <div class="bg-success-subtle rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width:80px;height:80px;">
                    <i class="bi bi-check-lg fs-2 text-success"></i>
                </div>
                <h2 class="fw-bold text-success">Order Confirmed!</h2>
                <p class="lead text-muted">Thank you for shopping with Paradise Textiles.</p>
            </div>

            <div class="card border-0 shadow-sm text-start mb-4">
                <div class="card-body">
                    <div class="row g-2 text-center mb-3">
                        <div class="col-6">
                            <div class="bg-light rounded p-3">
                                <p class="text-muted small mb-1">Order Number</p>
                                <code class="fs-5">{{ $order->order_number }}</code>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="bg-light rounded p-3">
                                <p class="text-muted small mb-1">Total Paid</p>
                                <span class="fw-bold fs-5 text-warning">৳{{ number_format($order->total_amount, 0) }}</span>
                            </div>
                        </div>
                    </div>

                    <h6 class="fw-bold mb-2">Items:</h6>
                    @foreach($order->items as $item)
                    <div class="d-flex justify-content-between py-1 border-bottom">
                        <span>{{ $item->product->name }} × {{ $item->quantity }}</span>
                        <span>৳{{ number_format($item->subtotal, 0) }}</span>
                    </div>
                    @endforeach

                    <div class="mt-3">
                        <p class="small text-muted mb-1"><strong>Delivering to:</strong></p>
                        <p class="small text-muted mb-0">{{ $order->shipping_name }} — {{ $order->shipping_address }}</p>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-3 justify-content-center flex-wrap">
                <a href="{{ route('account.orders') }}" class="btn btn-dark px-4">
                    <i class="bi bi-bag me-2"></i>View All Orders
                </a>
                <a href="{{ route('products.index') }}" class="btn btn-warning px-4">
                    <i class="bi bi-arrow-right me-2"></i>Continue Shopping
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
