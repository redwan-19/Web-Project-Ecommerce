<?php
/**
 * CIS324 Web Engineering - Global Header Layout
 * Integrates original styling with dynamic state (Cart count, User authentication, Flash messages).
 */
require_once __DIR__ . '/../../helpers/functions.php';
$cartTotalCount = cart_count();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Fashion Store - Online Shopping') ?></title>

    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />

    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">

    <!-- Original CSS -->
    <link rel="stylesheet" href="css/style.css">

    <!-- Modern Architecture UI Extensions -->
    <link rel="stylesheet" href="css/custom.css">
</head>
<body>

    <!-- Header Section Starts -->
    <header class="header">
        <section class="flex">
            <a href="index.php?page=home" class="logo">fahion<span>.</span></a>

            <!-- Search Bar (Submits to catalog filter) -->
            <form action="index.php" method="GET">
                <input type="hidden" name="page" value="home">
                <input type="search" id="search-bar" name="search" placeholder="Search fashion products..." value="<?= e($_GET['search'] ?? '') ?>">
                <label for="search-bar" class="fas fa-search" onclick="this.closest('form').submit()"></label>
            </form>

            <div class="icons">
                <div id="menu-bar" class="fas fa-bars"></div>
                <div id="theme-toggler" class="fas fa-moon"></div>
                <a href="index.php?page=home#featured" class="fas fa-heart" title="Wishlist"></a>
                
                <!-- Dynamic Cart Icon with Live Badge -->
                <a href="index.php?page=cart" class="cart-icon-wrapper" title="Shopping Cart">
                    <span class="fas fa-shopping-cart"></span>
                    <span class="cart-badge" style="<?= $cartTotalCount > 0 ? '' : 'display:none;' ?>"><?= $cartTotalCount ?></span>
                </a>

                <!-- Account Icon Button -->
                <div id="user-btn" class="fas fa-user" title="Account Menu"></div>
            </div>

            <!-- Standalone User Account Popup Box (Outside .icons) -->
            <div class="user-account-box" id="user-account-box">
                <?php if (is_authenticated()): ?>
                    <div class="user-box-header">
                        <div class="user-box-name"><?= e($_SESSION['user']['name']) ?></div>
                        <div class="user-box-role">
                            <span class="badge <?= is_admin() ? 'badge-danger' : 'badge-info' ?>"><?= ucfirst(e($_SESSION['user']['role'])) ?></span>
                        </div>
                    </div>
                    <div class="user-box-links">
                        <a href="index.php?page=orders"><i class="fas fa-box"></i> My Orders</a>
                        <?php if (is_admin()): ?>
                            <a href="index.php?page=admin"><i class="fas fa-tachometer-alt"></i> Admin Dashboard</a>
                            <a href="index.php?page=admin_orders"><i class="fas fa-shipping-fast"></i> Order Management</a>
                        <?php endif; ?>
                        <div class="user-box-divider"></div>
                        <a href="index.php?page=logout" class="logout-link"><i class="fas fa-sign-out-alt"></i> Sign Out</a>
                    </div>
                <?php else: ?>
                    <div class="user-box-header text-center">
                        <div class="user-box-name">Welcome Guest</div>
                        <small>Sign in to track orders & checkout</small>
                    </div>
                    <div class="user-box-links">
                        <a href="index.php?page=login" class="signin-highlight"><i class="fas fa-sign-in-alt"></i> Sign In / Login</a>
                        <a href="index.php?page=register"><i class="fas fa-user-plus"></i> Create New Account</a>
                        <a href="index.php?page=cart"><i class="fas fa-shopping-cart"></i> View My Cart</a>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </header>
    <!-- Header Section Ends -->

    <!-- Navbar Section (Slide-out menu) -->
    <nav class="navbar">
        <div class="user">
            <img src="images/Sabbir.jpg" alt="User Avatar">
            <h3><?= is_authenticated() ? e($_SESSION['user']['name']) : 'Sabbir A Redwan' ?></h3>
            <p style="font-size:1.3rem;color:#999;"><?= is_authenticated() ? ucfirst(e($_SESSION['user']['role'])) . ' Account' : 'Guest Shopper' ?></p>
        </div>

        <div class="links">
            <a href="index.php?page=home#home">home</a>
            <a href="index.php?page=home#products">products</a>
            <a href="index.php?page=home#featured">featured</a>
            <a href="index.php?page=home#deal">deal</a>
            <a href="index.php?page=home#review">review</a>
            <a href="index.php?page=cart">shopping cart (<?= $cartTotalCount ?>)</a>
            <?php if (is_authenticated()): ?>
                <a href="index.php?page=orders">my orders</a>
                <?php if (is_admin()): ?>
                    <a href="index.php?page=admin" style="color:var(--orange);font-weight:bold;">admin dashboard</a>
                <?php endif; ?>
                <a href="index.php?page=logout" style="color:#dc3545;">sign out</a>
            <?php else: ?>
                <a href="index.php?page=login">sign in</a>
                <a href="index.php?page=register">register</a>
            <?php endif; ?>
        </div>

        <div id="close" class="fas fa-times"></div>
    </nav>

    <!-- Flash Messages Component -->
    <?php require __DIR__ . '/messages.php'; ?>

