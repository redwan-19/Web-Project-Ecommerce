<?php
/**
 * CIS324 Web Engineering - OrderController
 * Manages Checkout, Server-side Address/Phone Validation, Order Placement, and History.
 */

require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/CartController.php';
require_once __DIR__ . '/../helpers/functions.php';

class OrderController {
    private Order $orderModel;
    private CartController $cartController;

    public function __construct() {
        $this->orderModel = new Order();
        $this->cartController = new CartController();
    }

    /**
     * Renders checkout page
     */
    public function checkout(): void {
        require_auth();

        $cartData = $this->cartController->getCartDetails();
        if (empty($cartData['items'])) {
            set_flash('warning', 'Your shopping cart is empty. Add products before checking out.');
            redirect('index.php?page=home');
        }

        $user = $_SESSION['user'];
        $pageTitle = 'Secure Checkout - Fashion Store';
        require __DIR__ . '/../views/checkout/index.php';
    }

    /**
     * Handles checkout form submission, validates inputs, and processes transaction
     */
    public function placeOrder(): void {
        require_auth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('index.php?page=checkout');
        }

        // Verify CSRF Token
        if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
            set_flash('danger', 'Security validation failed (CSRF). Please try submitting again.');
            redirect('index.php?page=checkout');
        }

        $cartData = $this->cartController->getCartDetails();
        if (empty($cartData['items'])) {
            set_flash('warning', 'Your cart is empty.');
            redirect('index.php?page=home');
        }

        // Sanitize inputs
        $name = sanitize_input($_POST['name'] ?? '');
        $phone = sanitize_input($_POST['phone'] ?? '');
        $address = sanitize_input($_POST['address'] ?? '');
        $paymentMethod = sanitize_input($_POST['payment_method'] ?? 'cash_on_delivery');

        // Server-Side Validation
        $errors = [];
        if (empty($name) || strlen($name) < 3) {
            $errors[] = 'Full name must be at least 3 characters long.';
        }
        if (!validate_field('phone', $phone)) {
            $errors[] = 'Please enter a valid phone number (digits, optional +, hyphens, or brackets).';
        }
        if (empty($address) || strlen($address) < 10) {
            $errors[] = 'Delivery address must be detailed (at least 10 characters).';
        }

        $allowedPayments = ['cash_on_delivery', 'card', 'bkash', 'nagad'];
        if (!in_array($paymentMethod, $allowedPayments, true)) {
            $errors[] = 'Invalid payment method selected.';
        }

        if (!empty($errors)) {
            set_flash('danger', implode('<br>', $errors));
            redirect('index.php?page=checkout');
        }

        try {
            $userId = (int)$_SESSION['user']['id'];
            $shippingData = [
                'name'           => $name,
                'phone'          => $phone,
                'address'        => $address,
                'payment_method' => $paymentMethod
            ];

            // Execute Transaction
            $result = $this->orderModel->createOrder($userId, $shippingData, $cartData['items']);

            // Clear session cart
            $_SESSION['cart'] = [];

            set_flash('success', "Congratulations! Your order <strong>{$result['order_number']}</strong> has been placed successfully.");
            redirect('index.php?page=order_confirmation&id=' . $result['order_id']);
        } catch (Exception $e) {
            set_flash('danger', 'Failed to place order: ' . $e->getMessage());
            redirect('index.php?page=checkout');
        }
    }

    /**
     * Customer order history view
     */
    public function history(): void {
        require_auth();

        $userId = (int)$_SESSION['user']['id'];
        $orders = $this->orderModel->getByUserId($userId);

        $pageTitle = 'My Order History - Fashion Store';
        require __DIR__ . '/../views/orders/index.php';
    }

    /**
     * Order confirmation receipt view
     */
    public function confirmation(): void {
        require_auth();

        $orderId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $order = $this->orderModel->getById($orderId);

        if (!$order || ($order['user_id'] != $_SESSION['user']['id'] && !is_admin())) {
            set_flash('danger', 'Order not found or access denied.');
            redirect('index.php?page=home');
        }

        $items = $this->orderModel->getItems($orderId);

        $pageTitle = 'Order Receipt - ' . e($order['order_number']);
        require __DIR__ . '/../views/orders/confirmation.php';
    }
}

