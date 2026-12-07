<?php
/**
 * CIS324 Web Engineering - Database Connection Configuration
 * PDO (PHP Data Objects) Database Connection with Prepared Statements
 */

return [
    'host'     => '127.0.0.1',
    'port'     => 3306,
    'dbname'   => 'ecommerce_db',
    'username' => 'root',
    'password' => '', // Standard default for XAMPP / local dev
    'charset'  => 'utf8mb4',
    'options'  => [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,        // Throw exceptions on SQL errors
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,               // Associative arrays by default
        PDO::ATTR_EMULATE_PREPARES   => false,                          // Native prepared statements (critical for SQLi defense)
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
    ]
];

