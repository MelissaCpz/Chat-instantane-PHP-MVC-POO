<?php

require_once "../config/database.php";
require_once "../models/Messages.php";
require_once "../controllers/ChatController.php";

$pdo = getPDO();
$messageModel = new Message($pdo);
$controller = new ChatController($messageModel);

$controller->chatPage();


?>