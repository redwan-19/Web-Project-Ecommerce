<?php
/**
 * CIS324 Web Engineering - ApiController
 * REST-like Web API endpoint returning structured JSON payloads.
 * Consumed by modern front-end JavaScript Fetch/AJAX for asynchronous state updates.
 */

require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/CartController.php';
require_once __DIR__ . '/../helpers/functions.php';

class ApiController {
    private Product $productModel;
    private CartController $cartController;

    public function __construct() {
        $this->productModel = new Product();
        $this->cartController = new CartController();
        header('Content-Type: application/json; charset=utf-8');
        header('X-Content-Type-Options: nosniff');
    }

    /**
     * Dispatch API action based on ?action=...
     */
    public function handle(): void {
        $action = $_GET['action'] ?? $_POST['action'] ?? '';

        // Support JSON request body
        $input = json_decode(file_get_contents('php://input'), true);
        if (is_array($input)) {
            $_POST = array_merge($_POST, $input);
        }

        switch ($action) {
            case 'add_to_cart':
                $this->addToCart();
                break;

            case 'update_cart':
                $this->updateCart();
                break;

            case 'check_stock':
                $this->checkStock();
                break;

            case 'get_cart':
                $this->getCart();
                break;

            default:
                $this->sendJson([
                    'success' => false,
                    'error'   => 'Invalid API endpoint or action.'
                ], 400);
        }
    }

    /**
     * API: Adds product to session cart asynchronously
     */
    private function addToCart(): void {
        $productId = (int)($_POST['product_id'] ?? 0);
        $quantity = max(1, (int)($_POST['quantity'] ?? 1));

        $product = $this->productModel->getById($productId);
        if (!$product) {
            $this->sendJson([
                'success' => false,
                'message' => 'Product was not found in catalog.'
            ], 404);
            return;
        }

        $currentInCart = $_SESSION['cart'][$productId] ?? 0;
        $requestedTotal = $currentInCart + $quantity;

        if ($product['stock_quantity'] < $requestedTotal) {
            $this->sendJson([
                'success'   => false,
                'message'   => "Insufficient stock! Only {$product['stock_quantity']} units available.",
                'available' => (int)$product['stock_quantity']
            ], 400);
            return;
        }

        $_SESSION['cart'][$productId] = $requestedTotal;
        $cartData = $this->cartController->getCartDetails();

        $this->sendJson([
            'success'    => true,
            'message'    => "'{$product['name']}' added to your shopping cart!",
            'cart_count' => $cartData['item_count'],
            'subtotal'   => $cartData['subtotal'],
            'product'    => [
                'id'    => (int)$product['id'],
                'name'  => $product['name'],
                'price' => (float)$product['price'],
                'image' => $product['image_url']
            ]
        ]);
    }

    /**
     * API: Asynchronously updates item quantity in cart
     */
    private function updateCart(): void {
        $productId = (int)($_POST['product_id'] ?? 0);
        $quantity = (int)($_POST['quantity'] ?? 1);

        if ($quantity <= 0) {
            unset($_SESSION['cart'][$productId]);
            $msg = 'Item removed from cart.';
        } else {
            $product = $this->productModel->getById($productId);
            if (!$product) {
                $this->sendJson(['success' => false, 'message' => 'Product not found.'], 404);
                return;
            }

            if ($product['stock_quantity'] < $quantity) {
                $_SESSION['cart'][$productId] = $product['stock_quantity'];
                $msg = "Stock limit reached. Set to {$product['stock_quantity']} units.";
            } else {
                $_SESSION['cart'][$productId] = $quantity;
                $msg = 'Cart quantity updated.';
            }
        }

        $cartData = $this->cartController->getCartDetails();

        $this->sendJson([
            'success'     => true,
            'message'     => $msg,
            'cart_count'  => $cartData['item_count'],
            'subtotal'    => $cartData['subtotal'],
            'tax'         => $cartData['tax'],
            'shipping'    => $cartData['shipping'],
            'grand_total' => $cartData['grand_total']
        ]);
    }

    /**
     * API: Real-time stock query endpoint
     */
    private function checkStock(): void {
        $productId = (int)($_GET['product_id'] ?? $_POST['product_id'] ?? 0);
        $product = $this->productModel->getById($productId);

        if (!$product) {
            $this->sendJson(['success' => false, 'message' => 'Product not found.'], 404);
            return;
        }

        $stock = (int)$product['stock_quantity'];
        $this->sendJson([
            'success'        => true,
            'product_id'     => $productId,
            'name'           => $product['name'],
            'stock_quantity' => $stock,
            'in_stock'       => ($stock > 0),
            'is_low_stock'   => ($stock > 0 && $stock <= 5)
        ]);
    }

    /**
     * API: Returns current cart status
     */
    private function getCart(): void {
        $cartData = $this->cartController->getCartDetails();
        $this->sendJson([
            'success' => true,
            'cart'    => $cartData
        ]);
    }

    /**
     * Helper to render JSON response with HTTP status
     */
    private function sendJson(array $data, int $status = 200): void {
        http_response_code($status);
        echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        exit;
    }
}

