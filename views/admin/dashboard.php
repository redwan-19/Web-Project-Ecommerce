<?php
/**
 * CIS324 Web Engineering - Admin Inventory Dashboard View
 * Provides real-time stock monitoring and product CRUD controls.
 */
require_once __DIR__ . '/../layouts/header.php';
?>

<section class="admin-dashboard">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:2.5rem; flex-wrap:wrap; gap:1.5rem;">
        <div>
            <h1 class="heading" style="margin-bottom:0; border:none;"> admin <span>inventory portal</span> </h1>
            <p style="font-size:1.4rem; color:#777; margin-top:.4rem;">Role-Based Access Control: Authorized as Administrator</p>
        </div>
        <div style="display:flex; gap:1rem;">
            <a href="index.php?page=admin_product_create" class="btn" style="padding:.8rem 2rem; font-size:1.4rem;">
                <i class="fas fa-plus-circle"></i> Add New Product
            </a>
            <a href="index.php?page=admin_orders" class="btn" style="background:#555; padding:.8rem 2rem; font-size:1.4rem;">
                <i class="fas fa-boxes"></i> Customer Orders
            </a>
        </div>
    </div>

    <!-- Metric Statistics Grid -->
    <div class="stats-grid">
        <div class="stat-card">
            <i class="fas fa-tshirt stat-icon"></i>
            <div class="stat-info">
                <h4>Total Catalog Items</h4>
                <div class="stat-number"><?= count($products) ?></div>
            </div>
        </div>

        <div class="stat-card" style="border-left-color: <?= $lowStockCount > 0 ? '#dc3545' : '#28a745' ?>;">
            <i class="fas fa-exclamation-triangle stat-icon" style="color: <?= $lowStockCount > 0 ? '#dc3545' : '#28a745' ?>;"></i>
            <div class="stat-info">
                <h4>Low Stock Alerts (&le;5)</h4>
                <div class="stat-number" style="color: <?= $lowStockCount > 0 ? '#dc3545' : '#28a745' ?>;"><?= $lowStockCount ?></div>
            </div>
        </div>

        <div class="stat-card" style="border-left-color: #17a2b8;">
            <i class="fas fa-shopping-bag stat-icon" style="color: #17a2b8;"></i>
            <div class="stat-info">
                <h4>Total Orders Placed</h4>
                <div class="stat-number"><?= count($orders) ?></div>
            </div>
        </div>

        <div class="stat-card" style="border-left-color: #28a745;">
            <i class="fas fa-dollar-sign stat-icon" style="color: #28a745;"></i>
            <div class="stat-info">
                <h4>Store Revenue</h4>
                <div class="stat-number"><?= format_price($totalRevenue) ?></div>
            </div>
        </div>
    </div>

    <!-- Product Inventory Table -->
    <div class="card">
        <div class="card-header">
            <h3>Inventory Stock Management (CRUD Table)</h3>
            <span style="font-size:1.3rem; color:#777;">Click product title or edit to modify details</span>
        </div>

        <div class="table-responsive">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Product Preview</th>
                        <th>Title & Category</th>
                        <th>Unit Price</th>
                        <th>Stock Available</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $prod): ?>
                        <tr>
                            <td>#<?= (int)$prod['id'] ?></td>
                            <td>
                                <img src="<?= e($prod['image_url']) ?>" alt="<?= e($prod['name']) ?>" class="table-thumb">
                            </td>
                            <td>
                                <strong style="font-size:1.5rem;"><?= e($prod['name']) ?></strong>
                                <div style="font-size:1.3rem; color:#777;">Category: <?= e($prod['category']) ?></div>
                            </td>
                            <td style="font-weight:bold; color:var(--orange);">
                                <?= format_price((float)$prod['price']) ?>
                            </td>
                            <td>
                                <span style="font-size:1.6rem; font-weight:600;"><?= (int)$prod['stock_quantity'] ?> units</span>
                            </td>
                            <td>
                                <?php 
                                $qty = (int)$prod['stock_quantity'];
                                if ($qty === 0) {
                                    echo '<span class="badge badge-danger">Out of Stock</span>';
                                } elseif ($qty <= 5) {
                                    echo '<span class="badge badge-warning">Low Stock (' . $qty . ')</span>';
                                } else {
                                    echo '<span class="badge badge-success">Healthy</span>';
                                }
                                ?>
                            </td>
                            <td>
                                <div style="display:flex; gap:.8rem;">
                                    <a href="index.php?page=admin_product_edit&id=<?= $prod['id'] ?>" class="btn" style="padding:.5rem 1.2rem; font-size:1.2rem; background:#007bff;">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    
                                    <form action="index.php?page=admin_product_delete" method="POST" onsubmit="return confirm('Are you sure you want to delete this product?');" style="display:inline;">
                                        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                                        <input type="hidden" name="id" value="<?= $prod['id'] ?>">
                                        <button type="submit" class="btn" style="padding:.5rem 1.2rem; font-size:1.2rem; background:#dc3545;">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>

