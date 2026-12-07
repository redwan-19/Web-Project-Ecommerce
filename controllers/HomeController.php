<?php
/**
 * CIS324 Web Engineering - HomeController
 * Handles catalog presentation, category filtering, search, and featured showcase.
 */

require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../helpers/functions.php';

class HomeController {
    private Product $productModel;

    public function __construct() {
        $this->productModel = new Product();
    }

    /**
     * Renders the store front page
     */
    public function index(): void {
        $category = isset($_GET['category']) ? sanitize_input($_GET['category']) : null;
        $search = isset($_GET['search']) ? sanitize_input($_GET['search']) : null;

        $products = $this->productModel->getAll($category, $search);
        $featuredProducts = $this->productModel->getFeatured(6);
        $categories = $this->productModel->getCategories();

        // Pass variables to view
        $pageTitle = 'Home - Modern Fashion Store';
        require __DIR__ . '/../views/home/index.php';
    }
}

