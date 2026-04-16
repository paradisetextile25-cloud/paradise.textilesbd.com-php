/**
 * Paradise Textiles — Global JavaScript
 * Handles: cart badge, add-to-cart buttons, general UI
 */

const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]')?.content;

// ---- Cart: Add to Cart (generic, used across pages) ----
async function addToCart(productId, quantity = 1, btn = null) {
    if (btn) {
        btn.disabled = true;
        btn.classList.add('btn-loading');
    }

    try {
        const res = await fetch('/cart/add', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN,
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            body: JSON.stringify({ product_id: productId, quantity }),
        });

        const data = await res.json();

        if (data.success) {
            // Update cart badge
            const badge = document.getElementById('cart-count');
            if (badge) badge.textContent = data.cart_count;

            // Show toast
            showToast(data.message, 'success');
        } else {
            showToast(data.message || 'Could not add to cart.', 'danger');
        }
    } catch (err) {
        showToast('Network error. Please try again.', 'danger');
    } finally {
        if (btn) {
            btn.disabled = false;
            btn.classList.remove('btn-loading');
        }
    }
}

// ---- Toast helper ----
function showToast(message, type = 'success') {
    const toastEl = document.getElementById('cart-toast');
    const msgEl   = document.getElementById('toast-message');

    if (!toastEl || !msgEl) {
        // Fallback: create one dynamically
        const wrapper = document.createElement('div');
        wrapper.style.cssText = 'position:fixed;bottom:20px;right:20px;z-index:9999;';
        wrapper.innerHTML = `
            <div class="alert alert-${type} alert-dismissible shadow" role="alert" style="min-width:260px;">
                ${message}
                <button type="button" class="btn-close" onclick="this.parentElement.parentElement.remove()"></button>
            </div>`;
        document.body.appendChild(wrapper);
        setTimeout(() => wrapper.remove(), 3500);
        return;
    }

    toastEl.className = `toast align-items-center text-bg-${type} border-0`;
    msgEl.textContent = message;
    const toast = new bootstrap.Toast(toastEl, { delay: 3000 });
    toast.show();
}

// ---- Attach add-to-cart listeners on DOM ready ----
document.addEventListener('DOMContentLoaded', function () {

    // Generic add-to-cart buttons (product cards)
    document.querySelectorAll('.add-to-cart-btn').forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            const productId = parseInt(this.dataset.productId);
            if (!productId) return;
            addToCart(productId, 1, this);
        });
    });

    // Auto-dismiss alerts after 4 seconds
    document.querySelectorAll('.alert[role="alert"]').forEach(el => {
        setTimeout(() => {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(el);
            bsAlert?.close();
        }, 4000);
    });

});
