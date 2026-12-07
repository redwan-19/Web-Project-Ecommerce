<?php
/**
 * CIS324 Web Engineering - Order Confirmation & Printable Invoice
 */
require_once __DIR__ . '/../layouts/header.php';
?>

<section class="confirmation-section">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:2rem; flex-wrap:wrap; gap:1rem;">
        <h1 class="heading" style="margin-bottom:0; border:none;"> order <span>confirmation</span> </h1>
        <div>
            <button onclick="window.print()" class="btn" style="background:#555; padding:.6rem 1.6rem; font-size:1.4rem;">
                <i class="fas fa-print"></i> Print Invoice
            </button>
            <a href="index.php?page=orders" class="btn" style="padding:.6rem 1.6rem; font-size:1.4rem;">
                <i class="fas fa-list"></i> All Orders
            </a>
        </div>
    </div>

    <div class="card" id="printable-receipt">
        <!-- Invoice Header -->
        <div style="display:flex; justify-content:space-between; align-items:flex-start; border-bottom:.15rem solid var(--light-color); padding-bottom:2rem; margin-bottom:2.5rem; flex-wrap:wrap; gap:2rem;">
            <div>
                <h2 style="font-size:2.8rem; color:var(--orange);">Fashion Store</h2>
                <p style="font-size:1.4rem; color:#777; margin-top:.4rem;">CIS324 E-Commerce Engineering Project</p>
                <p style="font-size:1.3rem; color:#777;">Dhaka, Bangladesh | Support: redwan241-16-043@diu.edu.bd</p>
            </div>
            <div style="text-align:right;">
                <h3 style="font-size:2rem; color:var(--black-color);">Invoice / Receipt</h3>
                <p style="font-size:1.5rem; font-weight:bold; color:var(--orange); margin:.4rem 0;">#<?= e($order['order_number']) ?></p>
                <p style="font-size:1.3rem; color:#777;">Date: <?= date('F j, Y, g:i A', strtotime($order['created_at'])) ?></p>
                <?php 
                $st = $order['order_status'];
                $badgeClass = ($st === 'completed') ? 'badge-success' : (($st === 'processing') ? 'badge-info' : (($st === 'pending') ? 'badge-warning' : 'badge-danger'));
                ?>
                <span class="badge <?= $badgeClass ?>" style="margin-top:.5rem;"><?= ucfirst(e($st)) ?></span>
            </div>
        </div>

        <!-- Customer & Delivery Details Grid -->
        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap:2.5rem; margin-bottom:3rem;">
            <div>
                <h4 style="font-size:1.5rem; color:#888; text-transform:uppercase; margin-bottom:.8rem;">Billed To</h4>
                <p style="font-size:1.6rem; font-weight:bold; color:var(--black-color);"><?= e($order['customer_name']) ?></p>
                <p style="font-size:1.4rem; color:#555;"><?= e($order['customer_email']) ?></p>
                <p style="font-size:1.4rem; color:#555;">Phone: <?= e($order['shipping_phone']) ?></p>
            </div>
            <div>
                <h4 style="font-size:1.5rem; color:#888; text-transform:uppercase; margin-bottom:.8rem;">Shipping Destination</h4>
                <p style="font-size:1.5rem; color:var(--black-color); line-height:1.5;"><?= nl2br(e($order['shipping_address'])) ?></p>
            </div>
            <div>
                <h4 style="font-size:1.5rem; color:#888; text-transform:uppercase; margin-bottom:.8rem;">Payment Information</h4>
                <p style="font-size:1.5rem; font-weight:bold; color:var(--black-color); text-transform:capitalize;">
                    <?= str_replace('_', ' ', e($order['payment_method'])) ?>
                </p>
                <p style="font-size:1.3rem; color:#28a745;"><i class="fas fa-check-circle"></i> Transaction Authorized</p>
            </div>
        </div>

        <!-- Order Items Breakdown -->
        <h3 style="font-size:1.8rem; margin-bottom:1.5rem; color:var(--black-color);">Items Ordered</h3>
        <div class="table-responsive">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Category</th>
                        <th>Unit Price</th>
                        <th>Quantity</th>
                        <th style="text-align:right;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $subtotalCalc = 0;
                    foreach ($items as $item): 
                        $subtotalCalc += (float)$item['subtotal'];
                    ?>
                        <tr>
                            <td style="display:flex; align-items:center; gap:1.2rem;">
                                <img src="<?= e($item['image_url']) ?>" alt="<?= e($item['product_name']) ?>" class="table-thumb">
                                <span style="font-weight:500;"><?= e($item['product_name']) ?></span>
                            </td>
                            <td><?= e($item['category']) ?></td>
                            <td><?= format_price((float)$item['unit_price']) ?></td>
                            <td><?= (int)$item['quantity'] ?></td>
                            <td style="text-align:right; font-weight:bold;"><?= format_price((float)$item['subtotal']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Summary Totals -->
        <div style="display:flex; justify-content:flex-end; margin-top:2.5rem;">
            <div style="min-width:28rem;">
                <div class="summary-line">
                    <span>Items Subtotal:</span>
                    <strong><?= format_price($subtotalCalc) ?></strong>
                </div>
                <div class="summary-line">
                    <span>Tax & Delivery:</span>
                    <strong><?= format_price((float)$order['total_amount'] - $subtotalCalc) ?></strong>
                </div>
                <div class="summary-line total">
                    <span>Final Amount:</span>
                    <span><?= format_price((float)$order['total_amount']) ?></span>
                </div>
            </div>
        </div>

        <div style="margin-top:3rem; padding-top:2rem; border-top:.1rem solid var(--light-color); text-align:center; font-size:1.3rem; color:#777;">
            Thank you for shopping with us! If you have any inquiries regarding this order, please quote reference <strong><?= e($order['order_number']) ?></strong>.
        </div>
    </div>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>

