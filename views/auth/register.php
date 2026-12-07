<?php
/**
 * CIS324 Web Engineering - Registration View
 */
require_once __DIR__ . '/../layouts/header.php';
?>

<section class="auth-section" style="max-width: 520px; margin: 4rem auto;">
    <div class="card">
        <div style="text-align: center; margin-bottom: 2.5rem;">
            <i class="fas fa-user-plus" style="font-size: 4rem; color: var(--orange); margin-bottom: 1rem;"></i>
            <h2 style="font-size: 2.4rem; color: var(--black-color);">Create New Account</h2>
            <p style="font-size: 1.4rem; color: #777;">Join Fashion Store for instant checkout and order tracking</p>
        </div>

        <form action="index.php?page=register_process" method="POST">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

            <div class="form-group">
                <label for="name">Full Legal Name *</label>
                <input type="text" id="name" name="name" class="form-control" placeholder="John Doe" required minlength="3">
            </div>

            <div class="form-group">
                <label for="email">Email Address *</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="john@example.com" required>
            </div>

            <div class="form-group">
                <label for="phone">Phone Number (Optional)</label>
                <input type="tel" id="phone" name="phone" class="form-control" placeholder="+8801700000000">
            </div>

            <div class="form-group">
                <label for="password">Password *</label>
                <input type="password" id="password" name="password" class="form-control" 
                       placeholder="At least 8 characters, 1 uppercase, 1 lowercase, 1 number" required
                       pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$">
                <small style="font-size:1.2rem; color:#777;">Must be &ge;8 chars, with at least 1 uppercase, 1 lowercase, and 1 digit.</small>
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirm Password *</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Re-enter password" required>
            </div>

            <button type="submit" class="btn" style="width: 100%; padding: 1.2rem; font-size: 1.7rem; margin-top: 1rem;">
                <i class="fas fa-user-check"></i> Register Account
            </button>
        </form>

        <div style="text-align: center; margin-top: 2.5rem; font-size: 1.4rem; border-top: .1rem solid var(--light-color); padding-top: 1.5rem;">
            Already have an account? <a href="index.php?page=login" style="color: var(--orange); font-weight: bold;">Sign in here</a>
        </div>
    </div>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>

