<?php
/**
 * CIS324 Web Engineering - Flash Messages Component
 */
require_once __DIR__ . '/../../helpers/functions.php';
$flash = get_flash();
?>
<?php if ($flash): ?>
    <div class="flash-container">
        <div class="alert alert-<?= e($flash['type']) ?>">
            <div>
                <i class="fas fa-<?= $flash['type'] === 'success' ? 'check-circle' : ($flash['type'] === 'danger' ? 'exclamation-circle' : 'info-circle') ?> mr-2"></i>
                <?= $flash['message'] // Safe HTML allowed from trusted controllers ?>
            </div>
            <button class="close-btn" onclick="this.closest('.alert').remove()">&times;</button>
        </div>
    </div>
<?php endif; ?>

