<?php
/**
 * CIS324 Web Engineering - Shopping Cart View
 */
require_once __DIR__ . '/../layouts/header.php';
?>

<section class="cart-section">
    <h1 class="heading"> shopping <span>cart</span> </h1>

    <?php if (empty($cartData['items'])): ?>
        <div class="card" style="text-align:center; padding: 5rem 2rem;">
            <i class="fas fa-shopping-cart" style="font-size: 6rem; color: #ccc; margin-bottom: 2rem;"></i>
            <h2 style="font-size: 2.4rem; color: var(--black-color);">Your shopping cart is currently empty.</h2>
            <p style="font-size: 1.6rem; color: #777; margin: 1rem 0 2.5rem 0;">Explore our fashion catalog and discover the latest styles.</p>
            <a href="index.php?page=home#products" class="btn">Start Shopping Now</a>
        </div>
    <?php else: ?>
        <div class="checkout-grid">
            <!-- Items Table -->
            <div class="card">
                <div class="card-header">
                    <h3>Cart Items (<?= $cartData['item_count'] ?>)</h3>
                    <a href="index.php?page=cart_clear" class="btn" style="background:#dc3545; padding:.5rem 1.4rem; font-size:1.3rem;" onclick="return confirm('Clear entire cart?');">
                        <i class="fas fa-trash-alt"></i> Clear Cart
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="custom-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Unit Price</th>
                                <th>Quantity</th>
                                <th>Subtotal</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cartData['items'] as $item): ?>
                                <tr id="cart-row-<?= $item['product']['id'] ?>">
                                    <td style="display:flex; align-items:center; gap:1.5rem;">
                                        <img src="<?= e($item['product']['image_url']) ?>" alt="<?= e($item['product']['name']) ?>" class="table-thumb">
                                        <div>
                                            <a href="index.php?page=product&id=<?= $item['product']['id'] ?>" style="font-weight:bold; color:var(--black-color);">
                                                <?= e($item['product']['name']) ?>
                                            </a>
                                            <div style="font-size:1.2rem; color:#777;"><?= e($item['product']['category']) ?></div>
                                        </div>
                                    </td>
                                    <td><?= format_price((float)$item['product']['price']) ?></td>
                                    <td>
                                        <!-- Synchronous & Asynchronous Quantity Updaters -->
                                        <form action="index.php?page=cart_update" method="POST" style="display:inline-flex; align-items:center; gap:.5rem;">
                                            <input type="hidden" name="product_id" value="<?= $item['product']['id'] ?>">
                                            <input type="number" 
                                                   name="quantity" 
                                                   value="<?= (int)$item['quantity'] ?>" 
                                                   min="1" 
                                                   max="<?= (int)$item['product']['stock_quantity'] ?>"
                                                   data-product-id="<?= $item['product']['id'] ?>"
                                                   class="form-control cart-table-qty" 
                                                   style="width: 7rem; padding: .6rem; text-align:center;">
                                            <noscript>
                                                <button type="submit" class="btn" style="padding:.4rem .8rem; font-size:1.2rem;">Update</button>
                                            </noscript>
                                        </form>
                                    </td>
                                    <td style="font-weight:bold; color:var(--orange);">
                                        <?= format_price((float)$item['subtotal']) ?>
                                    </td>
                                    <td>
                                        <a href="index.php?page=cart_remove&id=<?= $item['product']['id'] ?>" 
                                           style="color:#dc3545; font-size:1.8rem;" 
                                           title="Remove Item"
                                           onclick="return confirm('Remove this item from your cart?');">
                                            <i class="fas fa-times-circle"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div style="margin-top:2rem;">
                    <a href="index.php?page=home#products" class="btn" style="background:#555; padding:.7rem 2rem; font-size:1.4rem;">
                        <i class="fas fa-arrow-left"></i> Continue Shopping
                    </a>
                </div>
            </div>

            <!-- Order Summary Column -->
            <div>
                <div class="order-summary-box">
                    <h3 style="font-size: 2rem; border-bottom: .1rem solid var(--light-color); padding-bottom: 1.2rem; margin-bottom: 1.5rem;">
                        Order Summary
                    </h3>

                    <div class="summary-line">
                        <span>Items Subtotal:</span>
                        <strong id="cart-subtotal"><?= format_price($cartData['subtotal']) ?></strong>
                    </div>

                    <div class="summary-line">
                        <span>Estimated VAT (5%):</span>
                        <strong id="cart-tax"><?= format_price($cartData['tax']) ?></strong>
                    </div>

                    <div class="summary-line">
                        <span>Shipping Fee:</span>
                        <strong id="cart-shipping">
                            <?= $cartData['shipping'] == 0 ? '<span style="color:#28a745;">FREE</span>' : format_price($cartData['shipping']) ?>
                        </strong>
                    </div>

                    <div class="summary-line total">
                        <span>Grand Total:</span>
                        <span id="cart-grand-total"><?= format_price($cartData['grand_total']) ?></span>
                    </div>

                    <p style="font-size:1.2rem; color:#777; margin: 1.5rem 0;">
                        <i class="fas fa-truck"></i> Free standard shipping on orders over $50.00!
                    </p>

                    <a href="index.php?page=checkout" class="btn" style="width:100%; text-align:center; padding: 1.2rem; font-size:1.8rem;">
                        Proceed to Checkout <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>

