<?php
/**
 * CIS324 Web Engineering - Database Singleton Pattern
 * Provides a shared PDO instance ensuring one connection per lifecycle.
 */

class Database {
    private static ?PDO $instance = null;

    /**
     * Private constructor prevents external instantiation
     */
    private function __construct() {}

    /**
     * Retrieves the shared PDO instance
     * @return PDO
     * @throws PDOException
     */
    public static function getConnection(): PDO {
        if (self::$instance === null) {
            $config = require __DIR__ . '/../config/database.php';
            
            $dsn = sprintf(
                "mysql:host=%s;port=%d;dbname=%s;charset=%s",
                $config['host'],
                $config['port'],
                $config['dbname'],
                $config['charset']
            );

            try {
                self::$instance = new PDO(
                    $dsn,
                    $config['username'],
                    $config['password'],
                    $config['options']
                );
            } catch (PDOException $e) {
                // If database does not exist, let's provide a clear, helpful message
                die("<h3>Database Connection Error</h3>" .
                    "<p>Could not connect to MySQL server at <code>" . e($config['host']) . "</code>.</p>" .
                    "<p>Please ensure MySQL is running (e.g. in XAMPP / WAMP) and you have imported <code>database/schema.sql</code>.</p>" .
                    "<p><strong>Technical error:</strong> " . e($e->getMessage()) . "</p>");
            }
        }

        return self::$instance;
    }
}

