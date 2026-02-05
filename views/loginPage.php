<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion | Chat</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500&display=swap" rel="stylesheet">
</head>

<body>
    <form action="" method="POST" class="form_connexion_inscription">
        <h1>Connexion</h1>

        <!-- Message de succès après inscription -->
        <?php if(isset($_SESSION['message'])): ?>
            <p class="message_register"><?=$_SESSION['message'] ?></p>
        <?php endif; ?>

        <!-- Message d'erreur -->
        <p class="message_error"><?= $error ?? "" ?></p>

        <label>Adresse mail</label>
        <input type="email" name="email">

        <label>Mot de passe</label>
        <input type="password" name="password">

        <input type="submit" value="connexion" name="button_connexion">

        <p class="link">Vous n'avez pas de compte ? <a href="register.php">Inscrivez-vous</a></p>
    </form>
    
</body>

</html>