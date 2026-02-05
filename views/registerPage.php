<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription | Chat</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500&display=swap" rel="stylesheet">
</head>

<body>
    <form action="" method="POST" class="form_connexion_inscription">
        <h1>Inscription</h1>

        <!-- Message d'erreur -->
        <?php if(!empty($error)): ?>
            <p class="message_error"><?= $error ?? "" ?></p>
        <?php endif; ?>

        <label>Adresse mail</label>
        <input type="email" name="email">

        <label>Mot de passe</label>
        <input type="password" name="password1" class="password1">

        <label>Confirmation du mot de passe</label>
        <input type="password" name="password2" class="password2">

        <input type="submit" value="inscription" class="inscription">

        <p class="link">Vous avez déjà un compte ? <a href="login.php">Se connecter</a></p>
    </form>


    <script src="/public/js/password.js"></script>
</body>

</html>