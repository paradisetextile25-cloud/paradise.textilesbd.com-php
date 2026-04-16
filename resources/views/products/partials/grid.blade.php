@forelse($products as $product)
    @include('products.partials.card', ['product' => $product])
@empty
    <div class="col-12 text-center py-5">
        <i class="bi bi-search fs-1 text-muted"></i>
        <h5 class="text-muted mt-3">No products found</h5>
        <p class="text-muted">Try adjusting your filters or search terms.</p>
        <a href="{{ route('products.index') }}" class="btn btn-outline-dark">Clear Filters</a>
    </div>
@endforelse

@if($products->hasPages())
<div class="col-12 mt-4">
    {{ $products->links('pagination::bootstrap-5') }}
</div>
@endif
