<?php
/**
 * CIS324 Web Engineering - Front Controller & Application Router
 * Central entry point dispatching requests to controllers based on query parameters or clean paths.
 */

// Load Core Environment, Session Hardening, and Helper Functions
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/helpers/functions.php';

// Controllers Autoload / Require
require_once __DIR__ . '/controllers/HomeController.php';
require_once __DIR__ . '/controllers/ProductController.php';
require_once __DIR__ . '/controllers/CartController.php';
require_once __DIR__ . '/controllers/OrderController.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/AdminController.php';
require_once __DIR__ . '/controllers/ApiController.php';

// Resolve Target Route
$page = $_GET['page'] ?? 'home';

// Basic router dispatch table
switch ($page) {
    // -----------------------------------------
    // Storefront & Catalog
    // -----------------------------------------
    case 'home':
        $controller = new HomeController();
        $controller->index();
        break;

    case 'product':
        $controller = new ProductController();
        $controller->detail();
        break;

    // -----------------------------------------
    // Shopping Cart Management
    // -----------------------------------------
    case 'cart':
        $controller = new CartController();
        $controller->index();
        break;

    case 'cart_add':
        $controller = new CartController();
        $controller->add();
        break;

    case 'cart_update':
        $controller = new CartController();
        $controller->update();
        break;

    case 'cart_remove':
        $controller = new CartController();
        $controller->remove();
        break;

    case 'cart_clear':
        $controller = new CartController();
        $controller->clear();
        break;

    // -----------------------------------------
    // Checkout & Order Placement
    // -----------------------------------------
    case 'checkout':
        $controller = new OrderController();
        $controller->checkout();
        break;

    case 'order_place':
        $controller = new OrderController();
        $controller->placeOrder();
        break;

    case 'orders':
        $controller = new OrderController();
        $controller->history();
        break;

    case 'order_confirmation':
        $controller = new OrderController();
        $controller->confirmation();
        break;

    // -----------------------------------------
    // Authentication & User Lifecycle
    // -----------------------------------------
    case 'login':
        $controller = new AuthController();
        $controller->showLogin();
        break;

    case 'login_process':
        $controller = new AuthController();
        $controller->login();
        break;

    case 'register':
        $controller = new AuthController();
        $controller->showRegister();
        break;

    case 'register_process':
        $controller = new AuthController();
        $controller->register();
        break;

    case 'logout':
        $controller = new AuthController();
        $controller->logout();
        break;

    // -----------------------------------------
    // Administrator Inventory & Order Management
    // -----------------------------------------
    case 'admin':
        $controller = new AdminController();
        $controller->dashboard();
        break;

    case 'admin_product_create':
        $controller = new AdminController();
        $controller->createProduct();
        break;

    case 'admin_product_edit':
        $controller = new AdminController();
        $controller->editProduct();
        break;

    case 'admin_product_delete':
        $controller = new AdminController();
        $controller->deleteProduct();
        break;

    case 'admin_orders':
        $controller = new AdminController();
        $controller->orders();
        break;

    // -----------------------------------------
    // Asynchronous Web API (JSON)
    // -----------------------------------------
    case 'api':
        $controller = new ApiController();
        $controller->handle();
        break;

    // -----------------------------------------
    // 404 Fallback
    // -----------------------------------------
    default:
        http_response_code(404);
        set_flash('danger', 'The requested page "' . e($page) . '" was not found.');
        redirect('index.php?page=home');
        break;
}

