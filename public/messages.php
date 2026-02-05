<?php

require_once "../config/database.php";
require_once "../models/Messages.php";

session_start();

if (!isset($_SESSION['user'])) {
    exit("Non autorisé");
}

$user = $_SESSION['user'];

$pdo = getPDO();
$messageModel = new Message($pdo);

$messages = $messageModel->getAllMessages();

if (empty($messages)) {
    echo "<p>Démarrez un nouveau chat...</p>";
    exit;
}

foreach ($messages as $msg) {

    $isMine = ($msg['email'] === $user);
    $class = $isMine ? "your_message" : "others_message";
    $name  = $isMine ? "Vous" : htmlspecialchars($msg['email']);

    echo "
        <div class='message $class'>
            <span>$name</span>
            <p>" . htmlspecialchars($msg['message']) . "</p>
            <p class='date'>" . htmlspecialchars($msg['date']) . "</p>
        </div>
    ";
}


?>