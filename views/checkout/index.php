<?php
/**
 * CIS324 Web Engineering - Checkout View
 * Implements CSRF protection, input validation patterns, and order finalization.
 */
require_once __DIR__ . '/../layouts/header.php';
?>

<section class="checkout-section">
    <h1 class="heading"> secure <span>checkout</span> </h1>

    <div class="checkout-grid">
        <!-- Delivery Details Form -->
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-map-marker-alt" style="color:var(--orange);"></i> Shipping & Delivery Information</h3>
            </div>

            <form action="index.php?page=order_place" method="POST">
                <!-- CSRF Token -->
                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

                <div class="form-group">
                    <label for="name">Recipient Full Name *</label>
                    <input type="text" id="name" name="name" class="form-control" 
                           value="<?= e($user['name'] ?? '') ?>" required minlength="3">
                </div>

                <div class="form-group">
                    <label for="phone">Contact Phone Number * (RegEx Validated)</label>
                    <input type="tel" id="phone" name="phone" class="form-control" 
                           placeholder="+8801700000000 or (123) 456-7890" 
                           value="<?= e($user['phone'] ?? '') ?>" required>
                    <small style="font-size:1.2rem; color:#777;">Used exclusively for delivery dispatch updates.</small>
                </div>

                <div class="form-group">
                    <label for="address">Full Delivery Street Address *</label>
                    <textarea id="address" name="address" class="form-control" rows="3" required minlength="10" 
                              placeholder="House #, Street, Area/Thana, City, Postal Code"><?= e($user['address'] ?? '') ?></textarea>
                </div>

                <div class="form-group">
                    <label>Select Payment Method *</label>
                    <div style="display:flex; flex-direction:column; gap:1rem; margin-top:.8rem;">
                        <label style="display:flex; align-items:center; gap:1rem; font-size:1.5rem; cursor:pointer;">
                            <input type="radio" name="payment_method" value="cash_on_delivery" checked>
                            <i class="fas fa-money-bill-wave" style="color:#28a745;"></i> Cash On Delivery (Pay upon arrival)
                        </label>
                        <label style="display:flex; align-items:center; gap:1rem; font-size:1.5rem; cursor:pointer;">
                            <input type="radio" name="payment_method" value="card">
                            <i class="fas fa-credit-card" style="color:#007bff;"></i> Visa / Mastercard / Debit Card
                        </label>
                        <label style="display:flex; align-items:center; gap:1rem; font-size:1.5rem; cursor:pointer;">
                            <input type="radio" name="payment_method" value="bkash">
                            <i class="fas fa-mobile-alt" style="color:#e2136e;"></i> bKash Online Wallet
                        </label>
                        <label style="display:flex; align-items:center; gap:1rem; font-size:1.5rem; cursor:pointer;">
                            <input type="radio" name="payment_method" value="nagad">
                            <i class="fas fa-wallet" style="color:#f7931e;"></i> Nagad Digital Payment
                        </label>
                    </div>
                </div>

                <div style="margin-top: 3rem;">
                    <button type="submit" class="btn" style="width: 100%; padding: 1.4rem; font-size: 1.8rem;">
                        <i class="fas fa-lock"></i> Confirm & Place Order (<?= format_price($cartData['grand_total']) ?>)
                    </button>
                </div>
            </form>
        </div>

        <!-- Order Summary Side Card -->
        <div>
            <div class="order-summary-box">
                <h3 style="font-size: 2rem; border-bottom: .1rem solid var(--light-color); padding-bottom: 1.2rem; margin-bottom: 1.5rem;">
                    Items in Order (<?= count($cartData['items']) ?>)
                </h3>

                <div style="max-height: 28rem; overflow-y: auto; margin-bottom: 1.5rem;">
                    <?php foreach ($cartData['items'] as $item): ?>
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.2rem;">
                            <div style="display:flex; align-items:center; gap:1rem;">
                                <img src="<?= e($item['product']['image_url']) ?>" alt="<?= e($item['product']['name']) ?>" style="width:4.5rem; height:4.5rem; object-fit:cover; border-radius:.4rem;">
                                <div>
                                    <div style="font-size:1.4rem; font-weight:500;"><?= e($item['product']['name']) ?></div>
                                    <small style="color:#777;">Qty: <?= $item['quantity'] ?> &times; <?= format_price((float)$item['product']['price']) ?></small>
                                </div>
                            </div>
                            <span style="font-size:1.4rem; font-weight:bold;"><?= format_price((float)$item['subtotal']) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="summary-line">
                    <span>Subtotal:</span>
                    <strong><?= format_price($cartData['subtotal']) ?></strong>
                </div>
                <div class="summary-line">
                    <span>Tax (5%):</span>
                    <strong><?= format_price($cartData['tax']) ?></strong>
                </div>
                <div class="summary-line">
                    <span>Shipping:</span>
                    <strong><?= $cartData['shipping'] == 0 ? '<span style="color:#28a745;">FREE</span>' : format_price($cartData['shipping']) ?></strong>
                </div>
                <div class="summary-line total">
                    <span>Total Payable:</span>
                    <span><?= format_price($cartData['grand_total']) ?></span>
                </div>

                <div style="margin-top:2rem; font-size:1.3rem; color:#777; line-height:1.5;">
                    <i class="fas fa-shield-alt" style="color:var(--orange);"></i> 
                    All transactions are protected by end-to-end server-side encryption and prepared statement database integrity.
                </div>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>

