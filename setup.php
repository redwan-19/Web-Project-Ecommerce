<?php
/**
 * CIS324 Web Engineering - Database Auto-Installer / Migration Runner
 * Enables 1-click database initialization directly from browser or CLI.
 */

require_once __DIR__ . '/config/config.php';
$config = require __DIR__ . '/config/database.php';

$message = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' || (php_sapi_name() === 'cli')) {
    try {
        // Connect to MySQL server without selecting db first
        $dsn = sprintf("mysql:host=%s;port=%d;charset=%s", $config['host'], $config['port'], $config['charset']);
        $pdo = new PDO($dsn, $config['username'], $config['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]);

        // Read schema SQL
        $sqlFile = __DIR__ . '/database/schema.sql';
        if (!file_exists($sqlFile)) {
            throw new Exception("schema.sql file not found at " . $sqlFile);
        }

        $sql = file_get_contents($sqlFile);

        // Execute schema
        $pdo->exec($sql);

        $message = "Database '{$config['dbname']}' and seed data initialized successfully!";
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CIS324 Database Setup & Migration</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f0f2f5; padding: 40px; }
        .box { max-width: 650px; margin: 0 auto; background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        h1 { color: #ff9500; margin-top: 0; }
        .btn { background: #333; color: #fff; padding: 12px 24px; border: none; border-radius: 6px; font-size: 16px; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn:hover { background: #ff9500; }
        .alert { padding: 15px; border-radius: 6px; margin: 20px 0; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-danger { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        code { background: #f8f9fa; padding: 2px 6px; border-radius: 4px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="box">
        <h1>CIS324 E-Commerce Database Setup</h1>
        <p>This utility initializes the MySQL database tables (<code>users</code>, <code>products</code>, <code>orders</code>, <code>order_items</code>) and loads the default seed records.</p>
        
        <?php if ($message): ?>
            <div class="alert alert-success">
                <strong>Success:</strong> <?= htmlspecialchars($message) ?>
            </div>
            <p>You can now open the store front or test admin features:</p>
            <p>
                <a href="index.php?page=home" class="btn">Launch Storefront</a>
                <a href="index.php?page=login" class="btn" style="background:#ff9500;">Go to Sign In</a>
            </p>
        <?php elseif ($error): ?>
            <div class="alert alert-danger">
                <strong>Migration Error:</strong> <?= htmlspecialchars($error) ?>
            </div>
            <p>Ensure your MySQL server (e.g. XAMPP / WAMP) is running on port <code><?= htmlspecialchars($config['port']) ?></code>.</p>
        <?php endif; ?>

        <form method="POST">
            <p>Target Connection: <code><?= htmlspecialchars($config['username']) ?>@<?= htmlspecialchars($config['host']) ?>:<?= htmlspecialchars($config['port']) ?></code></p>
            <button type="submit" class="btn">Execute schema.sql &amp; Seed Database</button>
        </form>
    </div>
</body>
</html>

