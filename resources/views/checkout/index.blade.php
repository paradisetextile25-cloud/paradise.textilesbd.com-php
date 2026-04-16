@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="container py-4">
    <h2 class="fw-bold mb-4"><i class="bi bi-credit-card me-2"></i>Checkout</h2>

    <form id="checkout-form" method="POST" action="{{ route('checkout.process') }}">
        @csrf
        <input type="hidden" name="payment_intent_id" id="payment-intent-id" value="{{ $intent->id }}">

        <div class="row g-4">
            <!-- Left: Shipping + Payment -->
            <div class="col-lg-7">

                <!-- Shipping Information -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="fw-bold mb-3"><i class="bi bi-truck me-2"></i>Shipping Information</h5>
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-semibold small">Full Name *</label>
                                <input type="text" name="shipping_name" class="form-control @error('shipping_name') is-invalid @enderror"
                                       value="{{ old('shipping_name', $user->profile?->full_name ?? $user->name) }}" required>
                                @error('shipping_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold small">Delivery Address *</label>
                                <textarea name="shipping_address" class="form-control @error('shipping_address') is-invalid @enderror"
                                          rows="3" required placeholder="House/Flat, Road, Area, City">{{ old('shipping_address', $user->profile?->address) }}</textarea>
                                @error('shipping_address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Phone Number *</label>
                                <input type="tel" name="shipping_phone" class="form-control @error('shipping_phone') is-invalid @enderror"
                                       value="{{ old('shipping_phone', $user->profile?->phone) }}" required placeholder="+8801XXXXXXXXX">
                                @error('shipping_phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Email</label>
                                <input type="email" class="form-control bg-light" value="{{ $user->email }}" readonly>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold small">Order Notes (optional)</label>
                                <textarea name="notes" class="form-control" rows="2" placeholder="Any special delivery instructions...">{{ old('notes') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment Section -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="fw-bold mb-3"><i class="bi bi-shield-lock me-2"></i>Secure Payment</h5>
                        <div id="stripe-payment-element" class="p-3 border rounded bg-light mb-3"></div>
                        <div id="payment-errors" class="text-danger small mb-2"></div>
                        <p class="text-muted small mb-0">
                            <i class="bi bi-lock me-1"></i>Your payment is encrypted and secured by Stripe.
                        </p>
                    </div>
                </div>

            </div>

            <!-- Right: Order Summary -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm sticky-top" style="top:80px;">
                    <div class="card-body">
                        <h5 class="fw-bold mb-3">Order Summary</h5>
                        @foreach($items as $item)
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div class="d-flex align-items-center gap-2">
                                @if($item['product']->thumbnail)
                                <img src="{{ asset('storage/' . $item['product']->thumbnail) }}"
                                     class="rounded" style="width:40px;height:40px;object-fit:cover;" alt="">
                                @endif
                                <div>
                                    <div class="small fw-semibold">{{ $item['product']->name }}</div>
                                    <div class="text-muted x-small">Qty: {{ $item['quantity'] }}</div>
                                </div>
                            </div>
                            <span class="small">৳{{ number_format($item['subtotal'], 0) }}</span>
                        </div>
                        @endforeach

                        <hr>
                        <div class="d-flex justify-content-between mb-1">
                            <span>Subtotal</span>
                            <span>৳{{ number_format($total, 0) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1 text-muted small">
                            <span>Shipping</span>
                            <span>{{ $total >= 2000 ? 'Free' : '৳100' }}</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between fw-bold fs-5 mb-4">
                            <span>Total</span>
                            <span class="text-warning">৳{{ number_format($total >= 2000 ? $total : $total + 100, 0) }}</span>
                        </div>

                        <button type="submit" id="pay-btn" class="btn btn-warning btn-lg w-100 fw-bold">
                            <i class="bi bi-lock me-2"></i>Pay Now ৳{{ number_format($total >= 2000 ? $total : $total + 100, 0) }}
                        </button>
                        <p class="text-center text-muted small mt-2">
                            <i class="bi bi-shield-check me-1"></i>256-bit SSL encryption
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
(function() {
    const stripe  = Stripe('{{ config("services.stripe.key") }}');
    const elements = stripe.elements({ clientSecret: '{{ $intent->client_secret }}' });
    const payEl   = elements.create('payment');
    payEl.mount('#stripe-payment-element');

    const form = document.getElementById('checkout-form');
    const btn  = document.getElementById('pay-btn');
    const errDiv = document.getElementById('payment-errors');

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Processing...';
        errDiv.textContent = '';

        const { error, paymentIntent } = await stripe.confirmPayment({
            elements,
            redirect: 'if_required',
        });

        if (error) {
            errDiv.textContent = error.message;
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-lock me-2"></i>Pay Now';
            return;
        }

        if (paymentIntent && paymentIntent.status === 'succeeded') {
            document.getElementById('payment-intent-id').value = paymentIntent.id;
            form.submit();
        }
    });
})();
</script>
@endpush
