<?php
/**
 * CIS324 Web Engineering - AdminController
 * Provides Role-Based Access Control (RBAC) protected Inventory & Order Management.
 * Implements complete CRUD on Products and Order Lifecycle management.
 */

require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../helpers/functions.php';

class AdminController {
    private Product $productModel;
    private Order $orderModel;

    public function __construct() {
        require_admin(); // Strict RBAC boundary check on every action
        $this->productModel = new Product();
        $this->orderModel = new Order();
    }

    /**
     * Admin Dashboard: Inventory levels, stock warnings, overview stats
     */
    public function dashboard(): void {
        $products = $this->productModel->getAll();
        $orders = $this->orderModel->getAll();

        // Calculate statistics
        $totalRevenue = 0.0;
        $pendingOrders = 0;
        foreach ($orders as $ord) {
            if ($ord['order_status'] !== 'cancelled') {
                $totalRevenue += (float)$ord['total_amount'];
            }
            if ($ord['order_status'] === 'pending') {
                $pendingOrders++;
            }
        }

        $lowStockCount = 0;
        foreach ($products as $p) {
            if ((int)$p['stock_quantity'] <= 5) {
                $lowStockCount++;
            }
        }

        $pageTitle = 'Admin Inventory & Sales Dashboard';
        require __DIR__ . '/../views/admin/dashboard.php';
    }

    /**
     * Admin CRUD: Product Creation (Create)
     */
    public function createProduct(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
                set_flash('danger', 'CSRF validation failed.');
                redirect('index.php?page=admin_product_create');
            }

            $name = sanitize_input($_POST['name'] ?? '');
            $category = sanitize_input($_POST['category'] ?? '');
            $price = (float)($_POST['price'] ?? 0);
            $oldPrice = !empty($_POST['old_price']) ? (float)$_POST['old_price'] : null;
            $stockQuantity = (int)($_POST['stock_quantity'] ?? 0);
            $description = sanitize_input($_POST['description'] ?? '');
            $imageUrl = sanitize_input($_POST['image_url'] ?? 'images/p-1.png');
            $isFeatured = !empty($_POST['is_featured']) ? 1 : 0;

            $errors = [];
            if (empty($name)) $errors[] = 'Product name is required.';
            if ($price <= 0) $errors[] = 'Price must be greater than zero.';
            if ($stockQuantity < 0) $errors[] = 'Stock quantity cannot be negative.';

            if (!empty($errors)) {
                set_flash('danger', implode('<br>', $errors));
                redirect('index.php?page=admin_product_create');
            }

            $this->productModel->create([
                'name'           => $name,
                'category'       => $category,
                'price'          => $price,
                'old_price'      => $oldPrice,
                'stock_quantity' => $stockQuantity,
                'description'    => $description,
                'image_url'      => $imageUrl,
                'is_featured'    => $isFeatured
            ]);

            set_flash('success', "Product '{$name}' created successfully.");
            redirect('index.php?page=admin');
        }

        $pageTitle = 'Add New Product - Admin';
        $product = null; // Blank form
        $categories = $this->productModel->getCategories();
        require __DIR__ . '/../views/admin/product_form.php';
    }

    /**
     * Admin CRUD: Product Update (Update)
     */
    public function editProduct(): void {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $product = $this->productModel->getById($id);

        if (!$product) {
            set_flash('danger', 'Product not found.');
            redirect('index.php?page=admin');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
                set_flash('danger', 'CSRF validation failed.');
                redirect('index.php?page=admin_product_edit&id=' . $id);
            }

            $name = sanitize_input($_POST['name'] ?? '');
            $category = sanitize_input($_POST['category'] ?? '');
            $price = (float)($_POST['price'] ?? 0);
            $oldPrice = !empty($_POST['old_price']) ? (float)$_POST['old_price'] : null;
            $stockQuantity = (int)($_POST['stock_quantity'] ?? 0);
            $description = sanitize_input($_POST['description'] ?? '');
            $imageUrl = sanitize_input($_POST['image_url'] ?? $product['image_url']);
            $isFeatured = !empty($_POST['is_featured']) ? 1 : 0;

            $errors = [];
            if (empty($name)) $errors[] = 'Product name is required.';
            if ($price <= 0) $errors[] = 'Price must be greater than zero.';
            if ($stockQuantity < 0) $errors[] = 'Stock quantity cannot be negative.';

            if (!empty($errors)) {
                set_flash('danger', implode('<br>', $errors));
                redirect('index.php?page=admin_product_edit&id=' . $id);
            }

            $this->productModel->update($id, [
                'name'           => $name,
                'category'       => $category,
                'price'          => $price,
                'old_price'      => $oldPrice,
                'stock_quantity' => $stockQuantity,
                'description'    => $description,
                'image_url'      => $imageUrl,
                'is_featured'    => $isFeatured
            ]);

            set_flash('success', "Product #{$id} updated successfully.");
            redirect('index.php?page=admin');
        }

        $pageTitle = 'Edit Product #' . $id . ' - Admin';
        $categories = $this->productModel->getCategories();
        require __DIR__ . '/../views/admin/product_form.php';
    }

    /**
     * Admin CRUD: Product Deletion (Delete)
     */
    public function deleteProduct(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
                set_flash('danger', 'CSRF validation failed.');
                redirect('index.php?page=admin');
            }

            $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
            try {
                $this->productModel->delete($id);
                set_flash('success', "Product #{$id} deleted successfully.");
            } catch (Exception $e) {
                set_flash('danger', $e->getMessage());
            }
        }
        redirect('index.php?page=admin');
    }

    /**
     * Admin Order Management: List all orders and update statuses
     */
    public function orders(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
                set_flash('danger', 'CSRF validation failed.');
                redirect('index.php?page=admin_orders');
            }

            $orderId = (int)($_POST['order_id'] ?? 0);
            $newStatus = sanitize_input($_POST['order_status'] ?? '');

            if ($this->orderModel->updateStatus($orderId, $newStatus)) {
                set_flash('success', "Order #{$orderId} status updated to '{$newStatus}'.");
            } else {
                set_flash('danger', 'Failed to update order status.');
            }
            redirect('index.php?page=admin_orders');
        }

        $orders = $this->orderModel->getAll();
        $pageTitle = 'Order Fulfillment - Admin';
        require __DIR__ . '/../views/admin/orders.php';
    }
}

