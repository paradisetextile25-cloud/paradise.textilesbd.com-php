@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Overview')

@section('content')

<!-- Stats Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="text-primary mb-1"><i class="bi bi-receipt fs-2"></i></div>
            <h3 class="fw-bold mb-0">{{ $stats['total_orders'] }}</h3>
            <small class="text-muted">Total Orders</small>
            @if($stats['pending_orders'])
            <span class="badge bg-warning text-dark mt-1">{{ $stats['pending_orders'] }} pending</span>
            @endif
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="text-success mb-1"><i class="bi bi-currency-dollar fs-2"></i></div>
            <h3 class="fw-bold mb-0">৳{{ number_format($stats['total_revenue'], 0) }}</h3>
            <small class="text-muted">Total Revenue</small>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="text-warning mb-1"><i class="bi bi-box-seam fs-2"></i></div>
            <h3 class="fw-bold mb-0">{{ $stats['active_products'] }}</h3>
            <small class="text-muted">Active Products</small>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="text-info mb-1"><i class="bi bi-people fs-2"></i></div>
            <h3 class="fw-bold mb-0">{{ $stats['total_users'] }}</h3>
            <small class="text-muted">Customers</small>
            @if($stats['open_services'])
            <span class="badge bg-danger mt-1">{{ $stats['open_services'] }} open tickets</span>
            @endif
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Recent Orders -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0">Recent Orders</h6>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-dark">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Order #</th>
                                <th>Customer</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentOrders as $order)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.orders.show', $order->id) }}" class="text-decoration-none">
                                        <code>{{ $order->order_number }}</code>
                                    </a>
                                </td>
                                <td>{{ $order->user->name }}</td>
                                <td>৳{{ number_format($order->total_amount, 0) }}</td>
                                <td>
                                    <span class="badge bg-{{ $order->status_badge }}">{{ ucfirst($order->status) }}</span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Products -->
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent fw-bold">Top Selling Products</div>
            <div class="card-body">
                @forelse($topProducts as $p)
                <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                    <span class="small">{{ $p->name }}</span>
                    <span class="badge bg-warning text-dark">{{ $p->total_sold }} sold</span>
                </div>
                @empty
                <p class="text-muted small text-center py-3">No sales data yet.</p>
                @endforelse
            </div>
        </div>

        <!-- Quick Links -->
        <div class="card border-0 shadow-sm mt-3">
            <div class="card-header bg-transparent fw-bold">Quick Actions</div>
            <div class="card-body d-grid gap-2">
                <a href="{{ route('admin.products.create') }}" class="btn btn-warning btn-sm">
                    <i class="bi bi-plus me-1"></i>Add New Product
                </a>
                <a href="{{ route('admin.categories.create') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-plus me-1"></i>Add Category
                </a>
                <a href="{{ route('admin.services.index') }}" class="btn btn-outline-info btn-sm">
                    <i class="bi bi-headset me-1"></i>View Service Requests
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
