@extends('layouts.admin')

@section('title', 'Order ' . $order->order_number)
@section('page_title', 'Order: ' . $order->order_number)

@section('content')
<a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary btn-sm mb-3">
    <i class="bi bi-arrow-left me-1"></i>Back to Orders
</a>

<div class="row g-4">
    <div class="col-lg-8">
        <!-- Items -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-transparent fw-bold">Items Ordered</div>
            <div class="card-body p-0">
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
                            <td>{{ $item->product->name }}</td>
                            <td>৳{{ number_format($item->unit_price, 0) }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>৳{{ number_format($item->subtotal, 0) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <td colspan="3" class="text-end fw-bold">Total:</td>
                            <td class="fw-bold text-warning">৳{{ number_format($order->total_amount, 0) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Update Status -->
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Update Order Status</h6>
                <form method="POST" action="{{ route('admin.orders.status', $order->id) }}" class="d-flex gap-2">
                    @csrf @method('PATCH')
                    <select name="status" class="form-select">
                        @foreach(['pending','confirmed','processing','shipped','delivered','cancelled'] as $s)
                            <option value="{{ $s }}" {{ $order->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-warning text-nowrap">Update Status</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-transparent fw-bold">Customer</div>
            <div class="card-body">
                <p class="fw-semibold mb-1">{{ $order->user->name }}</p>
                <p class="text-muted small mb-1">{{ $order->user->email }}</p>
                @if($order->user->profile?->phone)
                    <p class="text-muted small mb-0"><i class="bi bi-telephone me-1"></i>{{ $order->user->profile->phone }}</p>
                @endif
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-transparent fw-bold">Shipping Address</div>
            <div class="card-body">
                <p class="fw-semibold mb-1">{{ $order->shipping_name }}</p>
                <p class="text-muted small mb-1">{{ $order->shipping_address }}</p>
                <p class="text-muted small mb-0"><i class="bi bi-telephone me-1"></i>{{ $order->shipping_phone }}</p>
                @if($order->notes)
                    <p class="text-muted small mt-2"><strong>Notes:</strong> {{ $order->notes }}</p>
                @endif
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent fw-bold">Payment Info</div>
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <td class="text-muted small">Method</td>
                        <td>{{ ucfirst($order->payment_method ?? '—') }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted small">Status</td>
                        <td><span class="badge bg-{{ $order->payment_badge }}">{{ ucfirst($order->payment_status) }}</span></td>
                    </tr>
                    @if($order->stripe_payment_id)
                    <tr>
                        <td class="text-muted small">Stripe ID</td>
                        <td><code class="small">{{ $order->stripe_payment_id }}</code></td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
