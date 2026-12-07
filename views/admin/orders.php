<?php
/**
 * CIS324 Web Engineering - Admin Order Fulfillment Management
 */
require_once __DIR__ . '/../layouts/header.php';
?>

<section class="admin-orders-section">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:2.5rem; flex-wrap:wrap; gap:1.5rem;">
        <div>
            <h1 class="heading" style="margin-bottom:0; border:none;"> customer <span>order fulfillment</span> </h1>
            <p style="font-size:1.4rem; color:#777; margin-top:.4rem;">Track order status, manage delivery pipeline, and inspect receipts</p>
        </div>
        <div>
            <a href="index.php?page=admin" class="btn" style="background:#555; padding:.7rem 1.8rem; font-size:1.4rem;">
                <i class="fas fa-arrow-left"></i> Back to Inventory
            </a>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Customer</th>
                        <th>Delivery Phone</th>
                        <th>Amount</th>
                        <th>Date</th>
                        <th>Current Status</th>
                        <th>Update Status</th>
                        <th>Receipt</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($orders)): ?>
                        <tr>
                            <td colspan="8" style="text-align:center; padding:3rem;">No customer orders placed yet.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td><strong><?= e($order['order_number']) ?></strong></td>
                                <td>
                                    <strong><?= e($order['customer_name']) ?></strong>
                                    <div style="font-size:1.2rem; color:#777;"><?= e($order['customer_email']) ?></div>
                                </td>
                                <td><?= e($order['shipping_phone']) ?></td>
                                <td style="font-weight:bold; color:var(--orange);">
                                    <?= format_price((float)$order['total_amount']) ?>
                                </td>
                                <td><?= date('M d, Y', strtotime($order['created_at'])) ?></td>
                                <td>
                                    <?php 
                                    $st = $order['order_status'];
                                    $badgeClass = ($st === 'completed') ? 'badge-success' : (($st === 'processing') ? 'badge-info' : (($st === 'pending') ? 'badge-warning' : 'badge-danger'));
                                    ?>
                                    <span class="badge <?= $badgeClass ?>"><?= ucfirst(e($st)) ?></span>
                                </td>
                                <td>
                                    <!-- Inline Status Form with CSRF Protection -->
                                    <form action="index.php?page=admin_orders" method="POST" style="display:flex; align-items:center; gap:.5rem;">
                                        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                                        <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                        
                                        <select name="order_status" class="form-control" style="padding:.5rem .8rem; font-size:1.3rem; width:13rem;">
                                            <option value="pending" <?= $st === 'pending' ? 'selected' : '' ?>>Pending</option>
                                            <option value="processing" <?= $st === 'processing' ? 'selected' : '' ?>>Processing</option>
                                            <option value="completed" <?= $st === 'completed' ? 'selected' : '' ?>>Completed</option>
                                            <option value="cancelled" <?= $st === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                                        </select>
                                        <button type="submit" class="btn" style="padding:.5rem 1rem; font-size:1.2rem;" title="Save Status">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>
                                </td>
                                <td>
                                    <a href="index.php?page=order_confirmation&id=<?= $order['id'] ?>" class="btn" style="background:#555; padding:.5rem 1rem; font-size:1.2rem;" target="_blank">
                                        <i class="fas fa-external-link-alt"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>

