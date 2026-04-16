/**
 * Paradise Textiles — Cart Page JavaScript
 * Handles: quantity update, item removal, cart clear (AJAX)
 */

document.addEventListener('DOMContentLoaded', function () {

    const CSRF = document.querySelector('meta[name="csrf-token"]')?.content;

    // ---- Quantity +/- buttons on cart page ----
    document.querySelectorAll('.qty-btn').forEach(btn => {
        btn.addEventListener('click', async function () {
            const productId = this.dataset.productId;
            const action    = this.dataset.action;
            const input     = document.querySelector(`.qty-input[data-product-id="${productId}"]`);
            if (!input) return;

            let qty = parseInt(input.value);
            if (action === 'plus')  qty = Math.min(qty + 1, parseInt(input.max));
            if (action === 'minus') qty = Math.max(qty - 1, 1);

            input.value = qty;
            await updateCart(productId, qty);
        });
    });

    // ---- Direct qty input change ----
    document.querySelectorAll('.qty-input').forEach(input => {
        input.addEventListener('change', async function () {
            const qty = Math.max(1, parseInt(this.value) || 1);
            this.value = qty;
            await updateCart(this.dataset.productId, qty);
        });
    });

    // ---- Remove item ----
    document.querySelectorAll('.remove-item').forEach(btn => {
        btn.addEventListener('click', async function () {
            const productId = this.dataset.productId;
            const row = document.getElementById(`cart-row-${productId}`);

            const res = await fetch('/cart/remove', {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': CSRF,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ product_id: productId }),
            });

            const data = await res.json();
            if (data.success) {
                row?.remove();
                updateBadge(data.cart_count);
                // If cart empty, reload to show empty state
                if (data.cart_count === 0) location.reload();
            }
        });
    });

    // ---- Clear Cart ----
    document.getElementById('clear-cart')?.addEventListener('click', async function () {
        if (!confirm('Clear all items from cart?')) return;

        const res = await fetch('/cart/clear', {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
        });
        const data = await res.json();
        if (data.success) location.reload();
    });

    // ---- Update cart (qty change) ----
    async function updateCart(productId, quantity) {
        const res = await fetch('/cart/update', {
            method: 'PATCH',
            headers: {
                'X-CSRF-TOKEN': CSRF,
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            body: JSON.stringify({ product_id: productId, quantity }),
        });

        const data = await res.json();
        if (data.success) {
            const subtotalEl = document.getElementById(`subtotal-${productId}`);
            const totalEl    = document.getElementById('cart-total');

            if (subtotalEl) subtotalEl.textContent = `৳${formatNumber(data.subtotal)}`;
            if (totalEl)    totalEl.textContent    = `৳${formatNumber(data.total)}`;

            updateBadge(data.cart_count);
        }
    }

    function updateBadge(count) {
        const badge = document.getElementById('cart-count');
        if (badge) badge.textContent = count;
    }

    function formatNumber(numStr) {
        // Convert "1234.56" → "1,234"
        return parseInt(parseFloat(numStr)).toLocaleString('en-BD');
    }

});
