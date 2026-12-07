/**
 * CIS324 Web Engineering - Modern Front-End AJAX & Fetch API Handler
 * Connects UI interactions to backend JSON Web API endpoints.
 */

document.addEventListener('DOMContentLoaded', () => {
    initAddToCartButtons();
    initCartQuantityUpdaters();
    initStockCheckers();
    initUserDropdown();
});

/**
 * User Account Popup Toggle (Smooth click, outside-click, and escape key)
 */
function initUserDropdown() {
    const userBtn = document.getElementById('user-btn');
    const userBox = document.getElementById('user-account-box');

    if (!userBtn || !userBox) return;

    userBtn.addEventListener('click', (e) => {
        e.preventDefault();
        e.stopPropagation();
        userBox.classList.toggle('active');
    });

    // Close when clicking outside
    document.addEventListener('click', (e) => {
        if (!userBox.contains(e.target) && e.target !== userBtn) {
            userBox.classList.remove('active');
        }
    });

    // Close on Escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            userBox.classList.remove('active');
        }
    });
}

/**
 * Toast Notification Dispatcher
 */
function showToast(message, type = 'success') {
    let container = document.getElementById('toast-container');
    if (!container) {
        container = document.createElement('div');
        container.id = 'toast-container';
        document.body.appendChild(container);
    }

    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    toast.innerHTML = `
        <span>${message}</span>
        <button style="background:none;border:none;color:#fff;margin-left:1rem;cursor:pointer;font-size:1.6rem;" onclick="this.parentElement.remove()">&times;</button>
    `;

    container.appendChild(toast);

    setTimeout(() => {
        toast.style.transition = 'opacity 0.4s ease';
        toast.style.opacity = '0';
        setTimeout(() => toast.remove(), 400);
    }, 3500);
}

/**
 * Updates cart count badge in navbar header
 */
function updateCartBadge(count) {
    const badges = document.querySelectorAll('.cart-badge');
    badges.forEach(badge => {
        badge.textContent = count;
        badge.style.display = count > 0 ? 'flex' : 'none';
    });
}

/**
 * Attaches asynchronous Fetch events to "Add to Cart" buttons
 */
function initAddToCartButtons() {
    const buttons = document.querySelectorAll('.ajax-add-to-cart');
    
    buttons.forEach(btn => {
        btn.addEventListener('click', async (e) => {
            e.preventDefault();
            const productId = btn.getAttribute('data-product-id');
            const qtyInput = document.querySelector(`.qty-input[data-product-id="${productId}"]`);
            const quantity = qtyInput ? parseInt(qtyInput.value, 10) : 1;

            const originalText = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> adding...';
            btn.disabled = true;

            try {
                const response = await fetch('index.php?page=api&action=add_to_cart', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({
                        product_id: parseInt(productId, 10),
                        quantity: quantity
                    })
                });

                const data = await response.json();

                if (data.success) {
                    showToast(data.message, 'success');
                    updateCartBadge(data.cart_count);
                } else {
                    showToast(data.message || 'Could not add to cart.', 'danger');
                }
            } catch (err) {
                console.error('Fetch error:', err);
                showToast('Network error while updating cart.', 'danger');
            } finally {
                btn.innerHTML = originalText;
                btn.disabled = false;
            }
        });
    });
}

/**
 * Asynchronously updates cart table quantities via Fetch API
 */
function initCartQuantityUpdaters() {
    const cartInputs = document.querySelectorAll('.cart-table-qty');

    cartInputs.forEach(input => {
        input.addEventListener('change', async () => {
            const productId = input.getAttribute('data-product-id');
            const newQty = parseInt(input.value, 10);

            try {
                const response = await fetch('index.php?page=api&action=update_cart', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        product_id: parseInt(productId, 10),
                        quantity: newQty
                    })
                });

                const data = await response.json();

                if (data.success) {
                    showToast(data.message, 'success');
                    updateCartBadge(data.cart_count);

                    // Update UI totals dynamically
                    const subtotalEl = document.getElementById('cart-subtotal');
                    const taxEl = document.getElementById('cart-tax');
                    const shippingEl = document.getElementById('cart-shipping');
                    const grandTotalEl = document.getElementById('cart-grand-total');

                    if (subtotalEl) subtotalEl.textContent = '$' + data.subtotal.toFixed(2);
                    if (taxEl) taxEl.textContent = '$' + data.tax.toFixed(2);
                    if (shippingEl) shippingEl.textContent = '$' + data.shipping.toFixed(2);
                    if (grandTotalEl) grandTotalEl.textContent = '$' + data.grand_total.toFixed(2);

                    if (newQty <= 0) {
                        const row = document.getElementById(`cart-row-${productId}`);
                        if (row) row.remove();
                    }
                } else {
                    showToast(data.message || 'Error updating cart.', 'warning');
                }
            } catch (err) {
                console.error('Cart update error:', err);
                showToast('Failed to connect to cart server.', 'danger');
            }
        });
    });
}

/**
 * Live Stock Check on product detail page
 */
function initStockCheckers() {
    const stockBadge = document.getElementById('live-stock-indicator');
    if (!stockBadge) return;

    const productId = stockBadge.getAttribute('data-product-id');
    if (!productId) return;

    fetch(`index.php?page=api&action=check_stock&product_id=${productId}`)
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                if (!data.in_stock) {
                    stockBadge.className = 'badge badge-danger';
                    stockBadge.textContent = 'Out of Stock';
                } else if (data.is_low_stock) {
                    stockBadge.className = 'badge badge-warning';
                    stockBadge.textContent = `Low Stock: Only ${data.stock_quantity} left`;
                } else {
                    stockBadge.className = 'badge badge-success';
                    stockBadge.textContent = `In Stock (${data.stock_quantity} units)`;
                }
            }
        })
        .catch(err => console.error('Stock query error:', err));
}

