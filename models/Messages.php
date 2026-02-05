<?php

class Message
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Récupère tous les messages du chat
     */
    public function getAllMessages(): array
    {
        $sql = "SELECT id, email, message, date 
                FROM messages 
                ORDER BY date ASC";

        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Ajoute un message dans la base
     */
    public function addMessage(string $email, string $message): void
    {
        $sql = "INSERT INTO messages (email, message, date)
                VALUES (:email, :message, NOW())";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':email', $email, PDO::PARAM_STR);
        $stmt->bindValue(':message', $message, PDO::PARAM_STR);
        $stmt->execute();
    }
}


?>