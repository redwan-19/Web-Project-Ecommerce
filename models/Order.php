<?php
/**
 * CIS324 Web Engineering - Order Model
 * Implements ACID Database Transactions for checkout, line items, and stock updates.
 * Guarantees referential integrity and prevents inventory race conditions.
 */

require_once __DIR__ . '/Database.php';

class Order {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    /**
     * Executes atomic order checkout within a database transaction
     * @param int $userId
     * @param array $shippingData
     * @param array $cartItemsDetails Array containing [product, quantity, subtotal]
     * @return array [order_id, order_number]
     * @throws Exception
     */
    public function createOrder(int $userId, array $shippingData, array $cartItemsDetails): array {
        if (empty($cartItemsDetails)) {
            throw new Exception("Cannot process an order with an empty shopping cart.");
        }

        // Calculate total amount
        $totalAmount = 0.0;
        foreach ($cartItemsDetails as $item) {
            $totalAmount += $item['subtotal'];
        }

        // Generate unique order reference (e.g., ORD-20261104-ABCD)
        $orderNumber = 'ORD-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));

        // BEGIN ACID TRANSACTION
        $this->db->beginTransaction();

        try {
            // 1. Verify stock availability and lock rows (SELECT ... FOR UPDATE)
            foreach ($cartItemsDetails as $item) {
                $checkStmt = $this->db->prepare("SELECT stock_quantity, name FROM products WHERE id = :id FOR UPDATE");
                $checkStmt->bindValue(':id', $item['product']['id'], PDO::PARAM_INT);
                $checkStmt->execute();
                $prod = $checkStmt->fetch();

                if (!$prod || (int)$prod['stock_quantity'] < (int)$item['quantity']) {
                    throw new Exception("Product '" . ($prod['name'] ?? 'Item') . "' does not have sufficient stock available.");
                }
            }

            // 2. Insert master Order record
            $orderSql = "INSERT INTO orders (order_number, user_id, total_amount, shipping_address, shipping_phone, payment_method, order_status)
                         VALUES (:order_number, :user_id, :total_amount, :shipping_address, :shipping_phone, :payment_method, 'pending')";
            $orderStmt = $this->db->prepare($orderSql);
            $orderStmt->bindValue(':order_number', $orderNumber, PDO::PARAM_STR);
            $orderStmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
            $orderStmt->bindValue(':total_amount', $totalAmount);
            $orderStmt->bindValue(':shipping_address', $shippingData['address'], PDO::PARAM_STR);
            $orderStmt->bindValue(':shipping_phone', $shippingData['phone'], PDO::PARAM_STR);
            $orderStmt->bindValue(':payment_method', $shippingData['payment_method'] ?? 'cash_on_delivery', PDO::PARAM_STR);
            $orderStmt->execute();

            $orderId = (int)$this->db->lastInsertId();

            // 3. Insert line items and decrement product stock
            $itemSql = "INSERT INTO order_items (order_id, product_id, quantity, unit_price, subtotal)
                        VALUES (:order_id, :product_id, :quantity, :unit_price, :subtotal)";
            $itemStmt = $this->db->prepare($itemSql);

            $stockSql = "UPDATE products SET stock_quantity = stock_quantity - :qty WHERE id = :id";
            $stockStmt = $this->db->prepare($stockSql);

            foreach ($cartItemsDetails as $item) {
                // Insert order item
                $itemStmt->bindValue(':order_id', $orderId, PDO::PARAM_INT);
                $itemStmt->bindValue(':product_id', $item['product']['id'], PDO::PARAM_INT);
                $itemStmt->bindValue(':quantity', $item['quantity'], PDO::PARAM_INT);
                $itemStmt->bindValue(':unit_price', $item['product']['price']);
                $itemStmt->bindValue(':subtotal', $item['subtotal']);
                $itemStmt->execute();

                // Decrement inventory stock
                $stockStmt->bindValue(':qty', $item['quantity'], PDO::PARAM_INT);
                $stockStmt->bindValue(':id', $item['product']['id'], PDO::PARAM_INT);
                $stockStmt->execute();
            }

            // COMMIT TRANSACTION
            $this->db->commit();

            return [
                'order_id'     => $orderId,
                'order_number' => $orderNumber,
                'total_amount' => $totalAmount
            ];
        } catch (Exception $e) {
            // ROLLBACK on any failure
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    /**
     * Retrieves all orders for a specific customer
     * @param int $userId
     * @return array
     */
    public function getByUserId(int $userId): array {
        $sql = "SELECT * FROM orders WHERE user_id = :user_id ORDER BY id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Admin: Retrieves all orders with user information
     * @return array
     */
    public function getAll(): array {
        $sql = "SELECT o.*, u.name AS customer_name, u.email AS customer_email 
                FROM orders o
                JOIN users u ON o.user_id = u.id
                ORDER BY o.id DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Retrieves an order by primary key ID
     * @param int $id
     * @return array|null
     */
    public function getById(int $id): ?array {
        $sql = "SELECT o.*, u.name AS customer_name, u.email AS customer_email 
                FROM orders o
                JOIN users u ON o.user_id = u.id
                WHERE o.id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $order = $stmt->fetch();
        return $order ?: null;
    }

    /**
     * Retrieves all line items for an order, joining product catalog info
     * @param int $orderId
     * @return array
     */
    public function getItems(int $orderId): array {
        $sql = "SELECT oi.*, p.name AS product_name, p.image_url, p.category 
                FROM order_items oi
                JOIN products p ON oi.product_id = p.id
                WHERE oi.order_id = :order_id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':order_id', $orderId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Updates status of an order (Admin function)
     * @param int $orderId
     * @param string $status
     * @return bool
     */
    public function updateStatus(int $orderId, string $status): bool {
        $allowed = ['pending', 'processing', 'completed', 'cancelled'];
        if (!in_array($status, $allowed, true)) {
            return false;
        }

        $stmt = $this->db->prepare("UPDATE orders SET order_status = :status WHERE id = :id");
        $stmt->bindValue(':status', $status, PDO::PARAM_STR);
        $stmt->bindValue(':id', $orderId, PDO::PARAM_INT);
        return $stmt->execute();
    }
}

