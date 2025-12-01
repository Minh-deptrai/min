<?php
session_start();
require 'config/database.php';
require 'app/models/Model.php';
require 'app/models/Product.php';
require 'app/models/Order.php';
require 'app/controllers/Controller.php';
require 'app/controllers/CartController.php';

$controller = new CartController();
$controller->checkout();
?>
