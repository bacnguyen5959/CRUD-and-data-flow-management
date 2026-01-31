<?php
require 'vendor/autoload.php';

use App\Controllers\HomeController;
use App\Controllers\ProductController;

// Router hoàn chỉnh
$page = $_GET['page'] ?? 'home';

switch ($page) {
    case 'home':
        $controller = new HomeController();
        $controller->index();
        break;
    
    // Product routes
    case 'product-list':
    case 'products':
        $controller = new ProductController();
        $controller->index();
        break;
        
    case 'product-detail':
        $controller = new ProductController();
        $controller->show();
        break;
        
    case 'product-add':
        $controller = new ProductController();
        $controller->create();
        break;
        
    case 'product-store':
        $controller = new ProductController();
        $controller->store();
        break;
        
    case 'product-edit':
        $controller = new ProductController();
        $controller->edit();
        break;
        
    case 'product-update':
        $controller = new ProductController();
        $controller->update();
        break;
        
    case 'product-delete':
        $controller = new ProductController();
        $controller->destroy();
        break;
    
    default:
        echo "404 - Page Not Found";
        break;
}