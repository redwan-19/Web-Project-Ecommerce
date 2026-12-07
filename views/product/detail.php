<?php
/**
 * CIS324 Web Engineering - Product Detail View
 */
require_once __DIR__ . '/../layouts/header.php';
?>

<section class="product-detail">
    <div style="margin-bottom: 2rem;">
        <a href="index.php?page=home#products" class="btn" style="padding: .6rem 1.8rem; font-size: 1.4rem;">
            <i class="fas fa-arrow-left"></i> Back to Catalog
        </a>
    </div>

    <div class="card">
        <div class="product-detail-container">
            <div>
                <img src="<?= e($product['image_url']) ?>" alt="<?= e($product['name']) ?>" class="product-detail-img">
            </div>

            <div class="product-detail-info">
                <span class="badge badge-info" style="margin-bottom: 1rem;"><?= e($product['category']) ?></span>
                <h2><?= e($product['name']) ?></h2>

                <div class="stars" style="color: var(--orange); font-size: 1.6rem; margin: .8rem 0;">
                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="far fa-star"></i>
                    <span style="color:#777; font-size:1.4rem;">(250 customer reviews)</span>
                </div>

                <div class="price-tag">
                    <?= format_price((float)$product['price']) ?>
                    <?php if (!empty($product['old_price'])): ?>
                        <span><?= format_price((float)$product['old_price']) ?></span>
                    <?php endif; ?>
                </div>

                <!-- Live Stock Status Check via Web API -->
                <div style="margin: 1.5rem 0;">
                    <label style="font-size:1.5rem; font-weight:bold; margin-right:1rem;">Availability:</label>
                    <span id="live-stock-indicator" 
                          data-product-id="<?= $product['id'] ?>" 
                          class="badge <?= $product['stock_quantity'] > 5 ? 'badge-success' : ($product['stock_quantity'] > 0 ? 'badge-warning' : 'badge-danger') ?>">
                        <?= $product['stock_quantity'] > 5 ? "In Stock ({$product['stock_quantity']} units)" : ($product['stock_quantity'] > 0 ? "Low Stock (Only {$product['stock_quantity']} left)" : "Out of Stock") ?>
                    </span>
                </div>

                <p style="font-size: 1.6rem; color: #555; line-height: 1.6; margin: 2rem 0;">
                    <?= nl2br(e($product['description'])) ?>
                </p>

                <?php if ($product['stock_quantity'] > 0): ?>
                    <form action="index.php?page=cart_add" method="POST" style="display:flex; align-items:center; gap:1.5rem; flex-wrap:wrap;">
                        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                        <input type="hidden" name="return_url" value="index.php?page=product&id=<?= $product['id'] ?>">

                        <div class="qty-input-group">
                            <button type="button" class="qty-btn" onclick="let input=this.nextElementSibling; if(input.value>1) input.value--;">-</button>
                            <input type="number" name="quantity" class="qty-input" value="1" min="1" max="<?= $product['stock_quantity'] ?>" data-product-id="<?= $product['id'] ?>">
                            <button type="button" class="qty-btn" onclick="let input=this.previousElementSibling; if(input.value < <?= $product['stock_quantity'] ?>) input.value++;">+</button>
                        </div>

                        <!-- Modern Fetch API Button -->
                        <button type="button" class="btn ajax-add-to-cart" data-product-id="<?= $product['id'] ?>">
                            <i class="fas fa-shopping-cart"></i> Add to Cart (AJAX)
                        </button>

                        <!-- Standard Form Fallback Submission -->
                        <noscript>
                            <button type="submit" class="btn">Add to Cart (Standard)</button>
                        </noscript>
                    </form>
                <?php else: ?>
                    <button class="btn" style="background:#888; cursor:not-allowed;" disabled>Currently Sold Out</button>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    <?php if (!empty($relatedProducts)): ?>
        <h2 class="heading" style="margin-top: 4rem;"> Related <span>Products</span> </h2>
        <div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 2rem;">
            <?php foreach (array_slice($relatedProducts, 0, 4) as $rel): ?>
                <div class="card" style="text-align:center;">
                    <img src="<?= e($rel['image_url']) ?>" alt="<?= e($rel['name']) ?>" style="height:18rem; object-fit:contain; width:100%;">
                    <h3 style="font-size:1.6rem; margin:1rem 0;"><?= e($rel['name']) ?></h3>
                    <div style="font-size:1.8rem; color:var(--orange); font-weight:bold;"><?= format_price((float)$rel['price']) ?></div>
                    <a href="index.php?page=product&id=<?= $rel['id'] ?>" class="btn" style="padding:.6rem 1.8rem; font-size:1.4rem; margin-top:1rem;">View Item</a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>

