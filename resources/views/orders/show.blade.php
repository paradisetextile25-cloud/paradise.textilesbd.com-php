@extends('layouts.app')

@section('title', 'Order ' . $order->order_number)

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0">Order Details</h3>
        <a href="{{ route('account.orders') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Back to Orders
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-transparent fw-bold">Items Ordered</div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Product</th>
                                    <th>Unit Price</th>
                                    <th>Qty</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            @if($item->product->thumbnail)
                                                <img src="{{ asset('storage/' . $item->product->thumbnail) }}"
                                                     class="rounded" style="width:50px;height:50px;object-fit:cover;">
                                            @endif
                                            <span class="fw-semibold">{{ $item->product->name }}</span>
                                        </div>
                                    </td>
                                    <td>৳{{ number_format($item->unit_price, 0) }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>৳{{ number_format($item->subtotal, 0) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="3" class="text-end fw-bold">Total:</td>
                                    <td class="fw-bold text-warning fs-5">৳{{ number_format($order->total_amount, 0) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-transparent fw-bold">Order Info</div>
                <div class="card-body">
                    <table class="table table-sm table-borderless mb-0">
                        <tr>
                            <td class="text-muted small">Order #</td>
                            <td><code>{{ $order->order_number }}</code></td>
                        </tr>
                        <tr>
                            <td class="text-muted small">Date</td>
                            <td>{{ $order->created_at->format('d M Y, h:i A') }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted small">Status</td>
                            <td>
                                <span class="badge bg-{{ $order->status_badge }}">{{ ucfirst($order->status) }}</span>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted small">Payment</td>
                            <td>
                                <span class="badge bg-{{ $order->payment_badge }}">{{ ucfirst($order->payment_status) }}</span>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent fw-bold">Shipping To</div>
                <div class="card-body">
                    <p class="fw-semibold mb-1">{{ $order->shipping_name }}</p>
                    <p class="text-muted small mb-1">{{ $order->shipping_address }}</p>
                    <p class="text-muted small mb-0"><i class="bi bi-telephone me-1"></i>{{ $order->shipping_phone }}</p>
                    @if($order->notes)
                    <p class="text-muted small mt-2"><i class="bi bi-chat-left me-1"></i>{{ $order->notes }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
