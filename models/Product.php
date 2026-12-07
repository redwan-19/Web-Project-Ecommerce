<?php
/**
 * CIS324 Web Engineering - Product Model
 * Manages product catalog, inventory stock levels, category filtering, and Admin CRUD.
 * Uses PDO prepared statements for all database interactions.
 */

require_once __DIR__ . '/Database.php';

class Product {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    /**
     * Retrieves all products with optional category and search filters
     * @param string|null $category
     * @param string|null $search
     * @return array
     */
    public function getAll(?string $category = null, ?string $search = null): array {
        $sql = "SELECT * FROM products WHERE 1=1";
        $params = [];

        if (!empty($category) && $category !== 'all') {
            $sql .= " AND category = :category";
            $params[':category'] = $category;
        }

        if (!empty($search)) {
            $sql .= " AND (name LIKE :search OR description LIKE :search)";
            $params[':search'] = '%' . $search . '%';
        }

        $sql .= " ORDER BY id DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Retrieves featured products for hero/spotlight sections
     * @param int $limit
     * @return array
     */
    public function getFeatured(int $limit = 6): array {
        $stmt = $this->db->prepare("SELECT * FROM products WHERE is_featured = 1 ORDER BY id DESC LIMIT :limit");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Retrieves a single product by primary key ID
     * @param int $id
     * @return array|null
     */
    public function getById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM products WHERE id = :id LIMIT 1");
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $product = $stmt->fetch();
        return $product ?: null;
    }

    /**
     * Retrieves multiple products by an array of IDs (useful for cart batch lookup)
     * @param array $ids
     * @return array Keyed by product ID
     */
    public function getByIds(array $ids): array {
        if (empty($ids)) {
            return [];
        }

        // Clean integer list for safe query
        $cleanIds = array_map('intval', $ids);
        $placeholders = implode(',', array_fill(0, count($cleanIds), '?'));

        $stmt = $this->db->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
        $stmt->execute($cleanIds);
        $rows = $stmt->fetchAll();

        $keyed = [];
        foreach ($rows as $row) {
            $keyed[$row['id']] = $row;
        }
        return $keyed;
    }

    /**
     * Retrieves distinct categories from the database
     * @return array
     */
    public function getCategories(): array {
        $stmt = $this->db->query("SELECT DISTINCT category FROM products WHERE category IS NOT NULL ORDER BY category ASC");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    /**
     * Admin CRUD: Create a new product
     * @param array $data
     * @return int
     */
    public function create(array $data): int {
        $sql = "INSERT INTO products (name, category, price, old_price, stock_quantity, description, image_url, is_featured) 
                VALUES (:name, :category, :price, :old_price, :stock_quantity, :description, :image_url, :is_featured)";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':name', $data['name'], PDO::PARAM_STR);
        $stmt->bindValue(':category', $data['category'], PDO::PARAM_STR);
        $stmt->bindValue(':price', (float)$data['price']);
        $stmt->bindValue(':old_price', !empty($data['old_price']) ? (float)$data['old_price'] : null);
        $stmt->bindValue(':stock_quantity', (int)$data['stock_quantity'], PDO::PARAM_INT);
        $stmt->bindValue(':description', $data['description'], PDO::PARAM_STR);
        $stmt->bindValue(':image_url', $data['image_url'], PDO::PARAM_STR);
        $stmt->bindValue(':is_featured', !empty($data['is_featured']) ? 1 : 0, PDO::PARAM_INT);

        $stmt->execute();
        return (int)$this->db->lastInsertId();
    }

    /**
     * Admin CRUD: Update existing product details
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update(int $id, array $data): bool {
        $sql = "UPDATE products SET 
                name = :name,
                category = :category,
                price = :price,
                old_price = :old_price,
                stock_quantity = :stock_quantity,
                description = :description,
                image_url = :image_url,
                is_featured = :is_featured
                WHERE id = :id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->bindValue(':name', $data['name'], PDO::PARAM_STR);
        $stmt->bindValue(':category', $data['category'], PDO::PARAM_STR);
        $stmt->bindValue(':price', (float)$data['price']);
        $stmt->bindValue(':old_price', !empty($data['old_price']) ? (float)$data['old_price'] : null);
        $stmt->bindValue(':stock_quantity', (int)$data['stock_quantity'], PDO::PARAM_INT);
        $stmt->bindValue(':description', $data['description'], PDO::PARAM_STR);
        $stmt->bindValue(':image_url', $data['image_url'], PDO::PARAM_STR);
        $stmt->bindValue(':is_featured', !empty($data['is_featured']) ? 1 : 0, PDO::PARAM_INT);

        return $stmt->execute();
    }

    /**
     * Admin CRUD: Delete a product
     * @param int $id
     * @return bool
     */
    public function delete(int $id): bool {
        // Check if referenced in order_items
        $checkStmt = $this->db->prepare("SELECT COUNT(*) FROM order_items WHERE product_id = :id");
        $checkStmt->bindValue(':id', $id, PDO::PARAM_INT);
        $checkStmt->execute();
        if ($checkStmt->fetchColumn() > 0) {
            // Cannot delete due to foreign key order history integrity
            throw new Exception("Product cannot be deleted because it is linked to existing customer orders. Consider setting stock to 0 instead.");
        }

        $stmt = $this->db->prepare("DELETE FROM products WHERE id = :id LIMIT 1");
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    /**
     * Atomically decrements product stock upon order completion
     * @param int $id
     * @param int $quantity
     * @return bool
     */
    public function decrementStock(int $id, int $quantity): bool {
        $stmt = $this->db->prepare("UPDATE products SET stock_quantity = stock_quantity - :qty 
                                     WHERE id = :id AND stock_quantity >= :qty");
        $stmt->bindValue(':qty', $quantity, PDO::PARAM_INT);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }

    /**
     * Checks if requested quantity is available in stock
     * @param int $id
     * @param int $requestedQty
     * @return bool
     */
    public function hasStock(int $id, int $requestedQty): bool {
        $stmt = $this->db->prepare("SELECT stock_quantity FROM products WHERE id = :id");
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $stock = $stmt->fetchColumn();
        return ($stock !== false && (int)$stock >= $requestedQty);
    }
}

