<?php
session_start();
require 'config/database.php';
require 'app/models/Model.php';
require 'app/models/User.php';
require 'app/controllers/Controller.php';
require 'app/controllers/UserController.php';

$controller = new UserController();
$controller->profile();
?>
