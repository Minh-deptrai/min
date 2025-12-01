<?php
session_start();
require 'config/database.php';
require 'app/models/Model.php';
require 'app/models/Rating.php';
require 'app/controllers/Controller.php';
require 'app/controllers/RatingController.php';

$controller = new RatingController();
$controller->add();
?>