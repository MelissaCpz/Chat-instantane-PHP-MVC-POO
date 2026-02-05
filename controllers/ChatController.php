<?php

class ChatController
{
    private Message $messageModel;

    public function __construct(Message $messageModel)
    {
        $this->messageModel = $messageModel;
    }

    public function chatPage()
    {
        session_start();

        if (!isset($_SESSION['user'])) {
            header("Location: login.php");
            exit;
        }

        $user = $_SESSION['user'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $message = trim($_POST['message'] ?? '');

            if ($message !== '') {
                $this->messageModel->addMessage($user, $message);
            }

            header('Location: chat.php');
            exit;
        }

        require_once __DIR__ . '/../views/chatPage.php';
    }
}

   

?>