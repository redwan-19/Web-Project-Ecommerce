<?php
/**
 * CIS324 Web Engineering - Login View
 */
require_once __DIR__ . '/../layouts/header.php';
?>

<section class="auth-section" style="max-width: 500px; margin: 4rem auto;">
    <div class="card">
        <div style="text-align: center; margin-bottom: 2.5rem;">
            <i class="fas fa-user-lock" style="font-size: 4rem; color: var(--orange); margin-bottom: 1rem;"></i>
            <h2 style="font-size: 2.4rem; color: var(--black-color);">Sign In to Your Account</h2>
            <p style="font-size: 1.4rem; color: #777;">Access your cart, order tracking, and account management</p>
        </div>

        <!-- Academic Demo Credentials Banner -->
        <div style="background: rgba(255, 149, 0, 0.1); border-left: .4rem solid var(--orange); padding: 1.2rem; border-radius: .6rem; margin-bottom: 2rem; font-size: 1.3rem;">
            <strong>Demo Evaluation Accounts:</strong><br>
            <span style="display:inline-block; margin-top:.4rem;">
                <i class="fas fa-user-shield"></i> <strong>Admin:</strong> <code>admin@ecommerce.test</code> | <code>AdminPassword123!</code>
            </span><br>
            <span style="display:inline-block; margin-top:.3rem;">
                <i class="fas fa-shopping-bag"></i> <strong>Customer:</strong> <code>customer@ecommerce.test</code> | <code>CustomerPassword123!</code>
            </span>
        </div>

        <form action="index.php?page=login_process" method="POST">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

            <div class="form-group">
                <label for="email"><i class="fas fa-envelope"></i> Email Address *</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="user@example.com" required autofocus>
            </div>

            <div class="form-group">
                <label for="password"><i class="fas fa-key"></i> Password *</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Enter your password" required>
            </div>

            <button type="submit" class="btn" style="width: 100%; padding: 1.2rem; font-size: 1.7rem; margin-top: 1rem;">
                <i class="fas fa-sign-in-alt"></i> Sign In
            </button>
        </form>

        <div style="text-align: center; margin-top: 2.5rem; font-size: 1.4rem; border-top: .1rem solid var(--light-color); padding-top: 1.5rem;">
            Don't have an account? <a href="index.php?page=register" style="color: var(--orange); font-weight: bold;">Create one here</a>
        </div>
    </div>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>

