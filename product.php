<?php
session_start();
require 'config/database.php';
require 'app/models/Model.php';
require 'app/models/Product.php';
require 'app/models/Rating.php';
require 'app/models/Wishlist.php';
require 'app/controllers/Controller.php';
require 'app/controllers/HomeController.php';

$controller = new HomeController();
$controller->product();
?>
