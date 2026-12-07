<?php
/**
 * CIS324 Web Engineering - Customer Order History View
 */
require_once __DIR__ . '/../layouts/header.php';
?>

<section class="orders-section">
    <h1 class="heading"> my order <span>history</span> </h1>

    <?php if (empty($orders)): ?>
        <div class="card" style="text-align:center; padding:5rem 2rem;">
            <i class="fas fa-box-open" style="font-size:6rem; color:#ccc; margin-bottom:2rem;"></i>
            <h2 style="font-size:2.2rem; color:var(--black-color);">You haven't placed any orders yet.</h2>
            <p style="font-size:1.5rem; color:#777; margin:1rem 0 2rem 0;">Browse our newest fashion collections and place your first order.</p>
            <a href="index.php?page=home#products" class="btn">Start Shopping</a>
        </div>
    <?php else: ?>
        <div class="card">
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Order Reference</th>
                            <th>Order Date</th>
                            <th>Payment Method</th>
                            <th>Total Amount</th>
                            <th>Status</th>
                            <th>Invoice</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td>
                                    <strong><?= e($order['order_number']) ?></strong>
                                </td>
                                <td><?= date('M d, Y - h:i A', strtotime($order['created_at'])) ?></td>
                                <td>
                                    <span style="text-transform:capitalize;">
                                        <?= str_replace('_', ' ', e($order['payment_method'])) ?>
                                    </span>
                                </td>
                                <td style="font-weight:bold; color:var(--orange);">
                                    <?= format_price((float)$order['total_amount']) ?>
                                </td>
                                <td>
                                    <?php 
                                    $st = $order['order_status'];
                                    $badgeClass = ($st === 'completed') ? 'badge-success' : (($st === 'processing') ? 'badge-info' : (($st === 'pending') ? 'badge-warning' : 'badge-danger'));
                                    ?>
                                    <span class="badge <?= $badgeClass ?>"><?= e($st) ?></span>
                                </td>
                                <td>
                                    <a href="index.php?page=order_confirmation&id=<?= $order['id'] ?>" class="btn" style="padding:.5rem 1.4rem; font-size:1.3rem;">
                                        <i class="fas fa-file-invoice"></i> Receipt
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>

