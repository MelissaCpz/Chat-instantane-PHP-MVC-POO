<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($user) ?> | Chat</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="chat">

        <!-- Bandeau utilisateur -->
        <div class="button-email">
            <span><?= htmlspecialchars($user) ?></span>
            <a href="logout.php" class="deconnexion-btn">Déconnexion</a>
        </div>

        <!-- messages -->
        <div class="messages_box"></div>
        <!-- fin messages -->

        <!-- Formulaire d’envoi -->
        <form action="" class="send_message" method="POST">
            <textarea name="message" cols="30" rows="2" placeholder="Votre message"></textarea>
            <input type="submit" value="Envoyer" name="send">
        </form>
    </div>


    <script src="../public/js/chat.js"></script>

</body>

</html>