@extends('layouts.admin')

@section('title', 'Edit Product')
@section('page_title', 'Edit: ' . $product->name)

@section('content')
<div class="row justify-content-center">
<div class="col-lg-9">
<a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary btn-sm mb-3">
    <i class="bi bi-arrow-left me-1"></i>Back to Products
</a>

<form method="POST" action="{{ route('admin.products.update', $product->id) }}" enctype="multipart/form-data">
    @csrf @method('PUT')

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Product Information</h6>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Product Name *</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $product->name) }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Description</label>
                        <textarea name="description" class="form-control" rows="5">{{ old('description', $product->description) }}</textarea>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Regular Price (৳) *</label>
                            <input type="number" name="price" class="form-control" value="{{ old('price', $product->price) }}" step="0.01" min="0" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Sale Price (৳)</label>
                            <input type="number" name="sale_price" class="form-control" value="{{ old('sale_price', $product->sale_price) }}" step="0.01" min="0">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Stock Quantity *</label>
                            <input type="number" name="stock_quantity" class="form-control" value="{{ old('stock_quantity', $product->stock_quantity) }}" min="0" required>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Existing Images -->
            @if($product->images->count())
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Current Images</h6>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($product->images as $image)
                        <div class="position-relative">
                            <img src="{{ asset('storage/' . $image->image_path) }}"
                                 class="rounded border {{ $image->is_primary ? 'border-warning border-3' : '' }}"
                                 style="width:80px;height:80px;object-fit:cover;">
                            @if($image->is_primary)
                                <span class="badge bg-warning text-dark position-absolute bottom-0 start-0" style="font-size:9px;">Primary</span>
                            @endif
                            <button type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0 p-0 delete-img-btn"
                                    style="width:20px;height:20px;font-size:10px;"
                                    data-image-id="{{ $image->id }}"
                                    data-product-id="{{ $product->id }}">&times;</button>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Upload New Images</h6>
                    <input type="file" name="images[]" class="form-control" multiple accept="image/*">
                    <small class="text-muted">New images will be added to existing ones.</small>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Category & SKU</h6>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Category *</label>
                        <select name="category_id" class="form-select" required>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">SKU</label>
                        <input type="text" name="sku" class="form-control form-control-sm" value="{{ old('sku', $product->sku) }}">
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Visibility</h6>
                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1"
                               id="is_active" {{ $product->is_active ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">Active</label>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_featured" value="1"
                               id="is_featured" {{ $product->is_featured ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_featured">Featured</label>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-warning w-100 fw-semibold">
                <i class="bi bi-check2 me-1"></i>Save Changes
            </button>
        </div>
    </div>
</form>
</div>
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.delete-img-btn').forEach(btn => {
    btn.addEventListener('click', async function() {
        if (!confirm('Delete this image?')) return;
        const productId = this.dataset.productId;
        const imageId   = this.dataset.imageId;
        const res = await fetch(`/admin/products/${productId}/images/${imageId}`, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
        });
        if ((await res.json()).success) {
            this.closest('.position-relative').remove();
        }
    });
});
</script>
@endpush
