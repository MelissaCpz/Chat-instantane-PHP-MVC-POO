<?php

require_once "../config/database.php";
require_once "../models/User.php";
require_once "../controllers/AuthController.php";

$pdo = getPDO();
$userModel = new User($pdo);
$controller = new AuthController($userModel);

$controller->registerPage();


?>

