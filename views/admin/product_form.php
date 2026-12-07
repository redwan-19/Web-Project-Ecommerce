<?php
/**
 * CIS324 Web Engineering - Admin Product Form (Create / Edit)
 */
require_once __DIR__ . '/../layouts/header.php';
$isEdit = !empty($product['id']);
$formAction = $isEdit ? 'index.php?page=admin_product_edit&id=' . $product['id'] : 'index.php?page=admin_product_create';
?>

<section class="admin-form-section" style="max-width: 700px; margin: 3rem auto;">
    <div style="margin-bottom: 2rem;">
        <a href="index.php?page=admin" class="btn" style="background:#555; padding:.6rem 1.6rem; font-size:1.4rem;">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>

    <div class="card">
        <div class="card-header">
            <h2><?= $isEdit ? 'Edit Product #' . $product['id'] : 'Add New Inventory Product' ?></h2>
        </div>

        <form action="<?= $formAction ?>" method="POST">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

            <div class="form-group">
                <label for="name">Product Title *</label>
                <input type="text" id="name" name="name" class="form-control" required
                       value="<?= e($product['name'] ?? '') ?>" placeholder="e.g. Men's Cotton Casual Shirt">
            </div>

            <div style="display:grid; grid-template-columns: 1fr 1fr; gap:1.5rem;">
                <div class="form-group">
                    <label for="category">Category *</label>
                    <input type="text" id="category" name="category" list="category-list" class="form-control" required
                           value="<?= e($product['category'] ?? 'Men') ?>" placeholder="Men, Women, Accessories">
                    <datalist id="category-list">
                        <option value="Men">
                        <option value="Women">
                        <option value="Accessories">
                        <option value="Footwear">
                    </datalist>
                </div>

                <div class="form-group">
                    <label for="stock_quantity">Initial Stock Quantity *</label>
                    <input type="number" id="stock_quantity" name="stock_quantity" class="form-control" required min="0"
                           value="<?= (int)($product['stock_quantity'] ?? 10) ?>">
                </div>
            </div>

            <div style="display:grid; grid-template-columns: 1fr 1fr; gap:1.5rem;">
                <div class="form-group">
                    <label for="price">Selling Price ($) *</label>
                    <input type="number" step="0.01" id="price" name="price" class="form-control" required min="0.01"
                           value="<?= e($product['price'] ?? '19.99') ?>">
                </div>

                <div class="form-group">
                    <label for="old_price">Original / Strikethrough Price ($)</label>
                    <input type="number" step="0.01" id="old_price" name="old_price" class="form-control" min="0"
                           value="<?= e($product['old_price'] ?? '') ?>" placeholder="Optional (e.g. 24.99)">
                </div>
            </div>

            <div class="form-group">
                <label for="image_url">Image Asset Path *</label>
                <input type="text" id="image_url" name="image_url" class="form-control" required
                       value="<?= e($product['image_url'] ?? 'images/p-1.png') ?>" placeholder="images/p-1.png">
                <small style="font-size:1.2rem; color:#777;">Existing assets: <code>images/p-1.png</code> through <code>images/p-10.png</code></small>
            </div>

            <div class="form-group">
                <label for="description">Detailed Description *</label>
                <textarea id="description" name="description" class="form-control" rows="4" required
                          placeholder="Provide garment specifications, material, and sizing details"><?= e($product['description'] ?? '') ?></textarea>
            </div>

            <div class="form-group" style="display:flex; align-items:center; gap:1rem;">
                <input type="checkbox" id="is_featured" name="is_featured" value="1" <?= !empty($product['is_featured']) ? 'checked' : '' ?> style="width:2rem; height:2rem;">
                <label for="is_featured" style="margin-bottom:0; cursor:pointer;">Promote as Featured Item on Storefront</label>
            </div>

            <div style="margin-top: 2.5rem;">
                <button type="submit" class="btn" style="width: 100%; padding: 1.2rem; font-size: 1.7rem;">
                    <i class="fas fa-save"></i> <?= $isEdit ? 'Save Product Changes' : 'Create Product Item' ?>
                </button>
            </div>
        </form>
    </div>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>

