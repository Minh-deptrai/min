<?php
session_start();
require 'config/database.php';
require 'app/models/Model.php';
require 'app/models/User.php';
require 'app/controllers/Controller.php';
require 'app/controllers/AuthController.php';

$controller = new AuthController();
$controller->register();
?>
