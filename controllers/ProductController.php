<?php
/**
 * CIS324 Web Engineering - ProductController
 * Manages product detail viewing and stock status.
 */

require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../helpers/functions.php';

class ProductController {
    private Product $productModel;

    public function __construct() {
        $this->productModel = new Product();
    }

    /**
     * Renders detailed product view
     */
    public function detail(): void {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $product = $this->productModel->getById($id);

        if (!$product) {
            set_flash('danger', 'The requested product could not be found.');
            redirect('index.php?page=home');
        }

        $relatedProducts = $this->productModel->getAll($product['category']);
        // Exclude current product from related list
        $relatedProducts = array_filter($relatedProducts, fn($p) => $p['id'] !== $product['id']);

        $pageTitle = e($product['name']) . ' - Product Details';
        require __DIR__ . '/../views/product/detail.php';
    }
}

