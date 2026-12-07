<?php
/**
 * CIS324 Web Engineering - Main Catalog View (Home)
 * Dynamically renders product catalog from MySQL database while preserving original styling.
 */
require_once __DIR__ . '/../layouts/header.php';
?>

<!-- Home Section Starts -->
<section class="home" id="home">
    <div class="content">
        <span>Special Offer</span>
        <h3>Sale Up To 50% Off</h3>
        <a href="#products" class="btn">Shop Now</a>
    </div>
    <div class="image">
        <img src="images/home-img.png" alt="Hero Fashion Showcase">
    </div>
</section>
<!-- Home Section Ends -->

<!-- Category Section Starts -->
<section class="category">
    <h1 class="heading"> shop by <span>category</span> </h1>

    <div class="box-container">
        <div class="box">
            <img src="images/cat-1.jpg" alt="Women Fashion Category">
            <div class="content">
                <span>up to 50% off</span>
                <h3>for women</h3>
                <a href="index.php?page=home&category=Women#products" class="btn">shop now</a>
            </div>
        </div>

        <div class="box">
            <img src="images/cat-2.jpg" alt="Men Fashion Category">
            <div class="content">
                <span>up to 50% off</span>
                <h3>for men</h3>
                <a href="index.php?page=home&category=Men#products" class="btn">shop now</a>
            </div>
        </div>
    </div>
</section>
<!-- Category Section Ends -->

<!-- Products Section Starts -->
<section class="products" id="products">
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;margin-bottom:1.5rem;">
        <h1 class="heading" style="margin-bottom:0;border:none;"> 
            <?= !empty($_GET['category']) ? '<span>' . e($_GET['category']) . '</span> collection' : 'latest <span>products</span>' ?>
        </h1>
        
        <!-- Category Filter Tabs -->
        <div style="display:flex;gap:1rem;margin-top:1rem;">
            <a href="index.php?page=home#products" class="btn" style="padding:.6rem 2rem;font-size:1.4rem;<?= empty($_GET['category']) ? 'background:var(--orange);' : '' ?>">All</a>
            <a href="index.php?page=home&category=Men#products" class="btn" style="padding:.6rem 2rem;font-size:1.4rem;<?= (($_GET['category'] ?? '') === 'Men') ? 'background:var(--orange);' : '' ?>">Men</a>
            <a href="index.php?page=home&category=Women#products" class="btn" style="padding:.6rem 2rem;font-size:1.4rem;<?= (($_GET['category'] ?? '') === 'Women') ? 'background:var(--orange);' : '' ?>">Women</a>
        </div>
    </div>

    <?php if (empty($products)): ?>
        <div class="card" style="text-align:center;padding:4rem;">
            <h3>No products found matching your criteria.</h3>
            <p style="font-size:1.5rem;color:#777;margin-top:1rem;">Try clearing your search query or selecting a different category.</p>
            <a href="index.php?page=home" class="btn" style="margin-top:2rem;">View All Products</a>
        </div>
    <?php else: ?>
        <!-- Primary Swiper Slider (First 5 products) -->
        <div class="swiper product-slider gap">
            <div class="swiper-wrapper">
                <?php 
                $sliderOne = array_slice($products, 0, 5);
                foreach ($sliderOne as $product): 
                ?>
                    <div class="swiper-slide">
                        <div class="slide">
                            <div class="icons">
                                <a href="index.php?page=product&id=<?= $product['id'] ?>" class="fas fa-eye" title="Quick View"></a>
                                <a href="javascript:void(0)" class="fas fa-heart" title="Save to Wishlist"></a>
                            </div>
                            <div class="image">
                                <img src="<?= e($product['image_url']) ?>" alt="<?= e($product['name']) ?>">
                            </div>
                            <div class="content">
                                <div class="stars">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="far fa-star"></i>
                                    <span>( 250 reviews )</span>
                                </div>
                                <h3>
                                    <a href="index.php?page=product&id=<?= $product['id'] ?>" style="color:inherit;">
                                        <?= e($product['name']) ?>
                                    </a>
                                </h3>
                                <div class="price">
                                    <?= format_price((float)$product['price']) ?>
                                    <?php if (!empty($product['old_price'])): ?>
                                        <span><?= format_price((float)$product['old_price']) ?></span>
                                    <?php endif; ?>
                                </div>

                                <!-- AJAX Add to Cart Button -->
                                <button type="button" class="btn ajax-add-to-cart" data-product-id="<?= $product['id'] ?>">
                                    <i class="fas fa-shopping-cart"></i> add to cart
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>

        <!-- Secondary Swiper Slider (Next products) -->
        <?php 
        $sliderTwo = array_slice($products, 5);
        if (!empty($sliderTwo)): 
        ?>
            <div class="swiper product-slider" style="margin-top:3rem;">
                <div class="swiper-wrapper">
                    <?php foreach ($sliderTwo as $product): ?>
                        <div class="swiper-slide">
                            <div class="slide">
                                <div class="icons">
                                    <a href="index.php?page=product&id=<?= $product['id'] ?>" class="fas fa-eye" title="Quick View"></a>
                                    <a href="javascript:void(0)" class="fas fa-heart" title="Save to Wishlist"></a>
                                </div>
                                <div class="image">
                                    <img src="<?= e($product['image_url']) ?>" alt="<?= e($product['name']) ?>">
                                </div>
                                <div class="content">
                                    <div class="stars">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="far fa-star"></i>
                                        <span>( 250 reviews )</span>
                                    </div>
                                    <h3>
                                        <a href="index.php?page=product&id=<?= $product['id'] ?>" style="color:inherit;">
                                            <?= e($product['name']) ?>
                                        </a>
                                    </h3>
                                    <div class="price">
                                        <?= format_price((float)$product['price']) ?>
                                        <?php if (!empty($product['old_price'])): ?>
                                            <span><?= format_price((float)$product['old_price']) ?></span>
                                        <?php endif; ?>
                                    </div>

                                    <button type="button" class="btn ajax-add-to-cart" data-product-id="<?= $product['id'] ?>">
                                        <i class="fas fa-shopping-cart"></i> add to cart
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</section>
<!-- Products Section Ends -->

<!-- Featured Section Starts -->
<section class="featured" id="featured">
    <h1 class="heading"> <span>featured</span> products </h1>

    <div class="box-container">
        <!-- Feature 1: Men's Clothing Preview -->
        <div class="box">
            <div class="image-container">
                <div class="small-images">
                    <img src="images/f-1-1.png" alt="Front Preview">
                    <img src="images/f-1-2.png" alt="Side Preview">
                    <img src="images/f-1-3.png" alt="Back Preview">
                </div>
                <div class="big-image">
                    <img src="images/f-1-1.png" alt="Main View">
                </div>
            </div>
            <div class="content">
                <h3>Men's Tailored Casual Shirt</h3>
                <div class="stars">
                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="far fa-star"></i>
                    <span>( 250 reviews )</span>
                </div>
                <p>Pure breathable cotton casual shirt designed for smart casual gatherings and workday meetings.</p>
                <div class="price">$15.99 <span>$18.99</span></div>
                <button type="button" class="btn ajax-add-to-cart" data-product-id="1">
                    <i class="fas fa-shopping-cart"></i> add to cart
                </button>
            </div>
        </div>

        <!-- Feature 2: Women's Clothing Preview -->
        <div class="box">
            <div class="image-container">
                <div class="small-images">
                    <img src="images/f-2-1.png" alt="Front Preview">
                    <img src="images/f-2-2.png" alt="Side Preview">
                    <img src="images/f-2-3.png" alt="Back Preview">
                </div>
                <div class="big-image">
                    <img src="images/f-2-1.png" alt="Main View">
                </div>
            </div>
            <div class="content">
                <h3>Women's Floral Summer Dress</h3>
                <div class="stars">
                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="far fa-star"></i>
                    <span>( 250 reviews )</span>
                </div>
                <p>Lightweight floral summer dress crafted from organic viscose with flared hemline.</p>
                <div class="price">$18.99 <span>$22.99</span></div>
                <button type="button" class="btn ajax-add-to-cart" data-product-id="2">
                    <i class="fas fa-shopping-cart"></i> add to cart
                </button>
            </div>
        </div>

        <!-- Feature 3: Men's Denim Jacket Preview -->
        <div class="box">
            <div class="image-container">
                <div class="small-images">
                    <img src="images/f-3-1.png" alt="Front Preview">
                    <img src="images/f-3-2.png" alt="Side Preview">
                    <img src="images/f-3-3.png" alt="Back Preview">
                </div>
                <div class="big-image">
                    <img src="images/f-3-1.png" alt="Main View">
                </div>
            </div>
            <div class="content">
                <h3>Men's Classic Denim Jacket</h3>
                <div class="stars">
                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="far fa-star"></i>
                    <span>( 250 reviews )</span>
                </div>
                <p>Durable washed denim jacket with metal button placket and twin chest flap pockets.</p>
                <div class="price">$24.99 <span>$29.99</span></div>
                <button type="button" class="btn ajax-add-to-cart" data-product-id="3">
                    <i class="fas fa-shopping-cart"></i> add to cart
                </button>
            </div>
        </div>
    </div>
</section>
<!-- Featured Section Ends -->

<!-- Deal Section Starts -->
<section class="deal" id="deal">
    <h1 class="heading"> special <span>deal</span> </h1>

    <div class="row">
        <div class="content">
            <span class="discount">up to 50% off</span>
            <h3 class="text">deal of the day</h3>
            <div class="count-down">
                <div class="box">
                    <h3 id="days">00</h3>
                    <span>days</span>
                </div>
                <div class="box">
                    <h3 id="hours">00</h3>
                    <span>hours</span>
                </div>
                <div class="box">
                    <h3 id="minutes">00</h3>
                    <span>minutes</span>
                </div>
                <div class="box">
                    <h3 id="seconds">00</h3>
                    <span>seconds</span>
                </div>
            </div>
            <a href="#products" class="btn">shop now</a>
        </div>

        <div class="image">
            <img src="images/counter-img.png" alt="Flash Deal Countdown">
        </div>
    </div>
</section>
<!-- Deal Section Ends -->

<!-- Review Section Starts -->
<section class="review" id="review">
    <h1 class="heading"> customer <span>reviews</span> </h1>

    <div class="swiper review-slider">
        <div class="swiper-wrapper">
            <div class="swiper-slide box">
                <div class="stars">
                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                </div>
                <p>"Outstanding quality fabrics and swift checkout process. The order tracking updates kept me informed every step."</p>
                <div class="user">
                    <img src="images/pic-1.png" alt="Reviewer John">
                    <div class="user-info">
                        <h3>John Deo</h3>
                        <span>Verified Buyer</span>
                    </div>
                </div>
            </div>

            <div class="swiper-slide box">
                <div class="stars">
                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                </div>
                <p>"Loved the interactive shopping cart and live stock counter! Got my order delivered safely in Dhaka within 24 hours."</p>
                <div class="user">
                    <img src="images/pic-2.png" alt="Reviewer Sarah">
                    <div class="user-info">
                        <h3>Sarah Connor</h3>
                        <span>Fashion Enthusiast</span>
                    </div>
                </div>
            </div>

            <div class="swiper-slide box">
                <div class="stars">
                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                </div>
                <p>"The responsive dark mode and smooth animations made browsing delightful on my mobile device."</p>
                <div class="user">
                    <img src="images/pic-3.png" alt="Reviewer Michael">
                    <div class="user-info">
                        <h3>Michael Tan</h3>
                        <span>Happy Customer</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Review Section Ends -->

<?php require __DIR__ . '/../layouts/footer.php'; ?>

