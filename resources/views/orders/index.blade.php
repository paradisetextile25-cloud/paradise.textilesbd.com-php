@extends('layouts.app')

@section('title', 'My Orders')

@section('content')
<div class="container py-4">
    <h3 class="fw-bold mb-4"><i class="bi bi-bag me-2"></i>My Orders</h3>

    @if($orders->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-bag-x fs-1 text-muted"></i>
            <h5 class="text-muted mt-3">No orders yet</h5>
            <a href="{{ route('products.index') }}" class="btn btn-warning mt-2">Start Shopping</a>
        </div>
    @else
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Order #</th>
                                <th>Date</th>
                                <th>Items</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Payment</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                            <tr>
                                <td><code class="text-dark">{{ $order->order_number }}</code></td>
                                <td>{{ $order->created_at->format('d M Y') }}</td>
                                <td>{{ $order->items->count() }} item(s)</td>
                                <td class="fw-semibold">৳{{ number_format($order->total_amount, 0) }}</td>
                                <td>
                                    <span class="badge bg-{{ $order->status_badge }}-subtle text-{{ $order->status_badge }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $order->payment_badge }}-subtle text-{{ $order->payment_badge }}">
                                        {{ ucfirst($order->payment_status) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('account.orders.show', $order->id) }}" class="btn btn-sm btn-outline-dark">
                                        <i class="bi bi-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @if($orders->hasPages())
            <div class="card-footer bg-transparent">
                {{ $orders->links('pagination::bootstrap-5') }}
            </div>
            @endif
        </div>
    @endif
</div>
@endsection
