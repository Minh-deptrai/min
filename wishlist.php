<?php
session_start();
require 'config/database.php';
require 'app/models/Model.php';
require 'app/models/Wishlist.php';
require 'app/controllers/Controller.php';
require 'app/controllers/WishlistController.php';

$controller = new WishlistController();
$controller->toggle();
?>