<?php
session_start();

// Load config
require 'config/database.php';

// Load Models
require 'app/models/Model.php';
require 'app/models/User.php';
require 'app/models/Product.php';
require 'app/models/Category.php';
require 'app/models/Order.php';
require 'app/models/Wishlist.php';
require 'app/models/Rating.php';

// Load Controllers
require 'app/controllers/Controller.php';
require 'app/controllers/HomeController.php';
require 'app/controllers/AuthController.php';
require 'app/controllers/CartController.php';
require 'app/controllers/UserController.php';
require 'app/controllers/WishlistController.php';
require 'app/controllers/RatingController.php';

// Simple Router
$page = $_GET['page'] ?? 'home';
$action = $_GET['action'] ?? 'index';

try {
    switch ($page) {
        case 'home':
            $controller = new HomeController();
            if ($action === 'product') {
                $controller->product();
            } else {
                $controller->index();
            }
            break;

        case 'auth':
            $controller = new AuthController();
            if ($action === 'login') {
                $controller->login();
            } elseif ($action === 'register') {
                $controller->register();
            } elseif ($action === 'logout') {
                $controller->logout();
            }
            break;

        case 'cart':
            $controller = new CartController();
            if ($action === 'add') {
                $controller->addToCart();
            } elseif ($action === 'view') {
                $controller->viewCart();
            } elseif ($action === 'remove') {
                $controller->removeFromCart();
            } elseif ($action === 'update') {
                $controller->updateCart();
            } elseif ($action === 'checkout') {
                $controller->checkout();
            }
            break;

        case 'user':
            $controller = new UserController();
            if ($action === 'profile') {
                $controller->profile();
            } elseif ($action === 'orders') {
                $controller->orders();
            } elseif ($action === 'order-detail') {
                $controller->orderDetail();
            }
            break;

        case 'wishlist':
            $controller = new WishlistController();
            if ($action === 'toggle') {
                $controller->toggle();
            } elseif ($action === 'view') {
                $controller->view();
            }
            break;

        case 'rating':
            $controller = new RatingController();
            if ($action === 'add') {
                $controller->add();
            }
            break;

        default:
            $controller = new HomeController();
            $controller->index();
    }
} catch (Exception $e) {
    die('Error: ' . htmlspecialchars($e->getMessage()));
}
?>
