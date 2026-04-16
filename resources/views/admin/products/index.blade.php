@extends('layouts.admin')

@section('title', 'Products')
@section('page_title', 'Manage Products')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <span class="text-muted small">{{ $products->total() }} products</span>
    </div>
    <a href="{{ route('admin.products.create') }}" class="btn btn-warning">
        <i class="bi bi-plus me-1"></i>Add Product
    </a>
</div>

<!-- Filters -->
<form method="GET" class="row g-2 mb-3">
    <div class="col-md-5">
        <input type="text" name="search" class="form-control form-control-sm" placeholder="Search by name..." value="{{ request('search') }}">
    </div>
    <div class="col-md-4">
        <select name="category" class="form-select form-select-sm">
            <option value="">All Categories</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <button type="submit" class="btn btn-sm btn-dark">Filter</button>
        <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-secondary">Clear</a>
    </div>
</form>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                @if($product->thumbnail)
                                    <img src="{{ asset('storage/' . $product->thumbnail) }}"
                                         class="rounded" style="width:45px;height:45px;object-fit:cover;">
                                @else
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width:45px;height:45px;">
                                        <i class="bi bi-image text-muted"></i>
                                    </div>
                                @endif
                                <div>
                                    <div class="fw-semibold small">{{ $product->name }}</div>
                                    @if($product->sku)<small class="text-muted">SKU: {{ $product->sku }}</small>@endif
                                </div>
                            </div>
                        </td>
                        <td><span class="badge bg-secondary-subtle text-secondary">{{ $product->category->name }}</span></td>
                        <td>
                            ৳{{ number_format($product->price, 0) }}
                            @if($product->sale_price)
                                <br><small class="text-danger">Sale: ৳{{ number_format($product->sale_price, 0) }}</small>
                            @endif
                        </td>
                        <td>
                            <span class="{{ $product->stock_quantity <= 5 ? 'text-danger' : 'text-success' }} fw-semibold">
                                {{ $product->stock_quantity }}
                            </span>
                        </td>
                        <td>
                            @if($product->is_active)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-secondary">Inactive</span>
                            @endif
                            @if($product->is_featured)
                                <span class="badge bg-warning text-dark">Featured</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.products.destroy', $product->id) }}"
                                      onsubmit="return confirm('Delete this product?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">No products found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($products->hasPages())
    <div class="card-footer bg-transparent">
        {{ $products->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection
