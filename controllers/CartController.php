<?php
/**
 * CIS324 Web Engineering - CartController
 * Manages customer shopping cart lifecycle via hardened server sessions.
 */

require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../helpers/functions.php';

class CartController {
    private Product $productModel;

    public function __construct() {
        $this->productModel = new Product();
        if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
    }

    /**
     * Renders shopping cart view with computed totals
     */
    public function index(): void {
        $cartData = $this->getCartDetails();
        $pageTitle = 'Shopping Cart - Fashion Store';
        require __DIR__ . '/../views/cart/index.php';
    }

    /**
     * Helper to compute detailed cart items and totals
     * @return array
     */
    public function getCartDetails(): array {
        $cart = $_SESSION['cart'] ?? [];
        $items = [];
        $subtotal = 0.0;

        if (!empty($cart)) {
            $productIds = array_keys($cart);
            $products = $this->productModel->getByIds($productIds);

            foreach ($cart as $id => $quantity) {
                if (isset($products[$id])) {
                    $prod = $products[$id];
                    $lineTotal = (float)$prod['price'] * (int)$quantity;
                    $subtotal += $lineTotal;

                    $items[] = [
                        'product'  => $prod,
                        'quantity' => (int)$quantity,
                        'subtotal' => $lineTotal
                    ];
                }
            }
        }

        $tax = $subtotal * 0.05; // 5% VAT
        $shipping = ($subtotal > 50 || $subtotal == 0) ? 0.0 : 5.0; // Free shipping over $50
        $grandTotal = $subtotal + $tax + $shipping;

        return [
            'items'       => $items,
            'subtotal'    => $subtotal,
            'tax'         => $tax,
            'shipping'    => $shipping,
            'grand_total' => $grandTotal,
            'item_count'  => array_sum($cart)
        ];
    }

    /**
     * Adds an item to the shopping cart (Supports POST and GET)
     */
    public function add(): void {
        $productId = (int)($_POST['product_id'] ?? $_GET['id'] ?? $_GET['product_id'] ?? 0);
        $quantity = max(1, (int)($_POST['quantity'] ?? $_GET['quantity'] ?? 1));

        if ($productId > 0) {
            $product = $this->productModel->getById($productId);
            if (!$product) {
                set_flash('danger', 'Selected product was not found.');
                redirect('index.php?page=home');
            }

            $currentInCart = $_SESSION['cart'][$productId] ?? 0;
            $requestedTotal = $currentInCart + $quantity;

            if ($product['stock_quantity'] < $requestedTotal) {
                set_flash('warning', "Sorry, only {$product['stock_quantity']} units of '{$product['name']}' are available in stock.");
            } else {
                $_SESSION['cart'][$productId] = $requestedTotal;
                set_flash('success', "'{$product['name']}' was added to your shopping cart!");
            }

            // Redirect back or to cart
            $returnUrl = $_POST['return_url'] ?? $_GET['return_url'] ?? 'index.php?page=cart';
            redirect($returnUrl);
        } else {
            redirect('index.php?page=cart');
        }
    }

    /**
     * Updates quantity of an item in cart
     */
    public function update(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $productId = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
            $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

            if ($quantity <= 0) {
                unset($_SESSION['cart'][$productId]);
                set_flash('info', 'Item removed from your cart.');
            } else {
                $product = $this->productModel->getById($productId);
                if ($product && $product['stock_quantity'] < $quantity) {
                    $_SESSION['cart'][$productId] = $product['stock_quantity'];
                    set_flash('warning', "Stock limit reached. Quantity adjusted to available stock ({$product['stock_quantity']}).");
                } else {
                    $_SESSION['cart'][$productId] = $quantity;
                    set_flash('success', 'Cart updated successfully.');
                }
            }
        }
        redirect('index.php?page=cart');
    }

    /**
     * Removes an item from the cart
     */
    public function remove(): void {
        $productId = isset($_POST['product_id']) ? (int)$_POST['product_id'] : (int)($_GET['id'] ?? 0);
        if (isset($_SESSION['cart'][$productId])) {
            unset($_SESSION['cart'][$productId]);
            set_flash('info', 'Item removed from cart.');
        }
        redirect('index.php?page=cart');
    }

    /**
     * Clears all items from the cart
     */
    public function clear(): void {
        $_SESSION['cart'] = [];
        set_flash('info', 'Shopping cart cleared.');
        redirect('index.php?page=cart');
    }
}

