<?php

require_once "../models/User.php";

class AuthController
{
    private User $userModel;

    public function __construct(User $userModel)
    {
        $this->userModel = $userModel;
    }

    public function loginPage()
    {
        session_start();
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $email = trim($_POST['email'] ?? '');
            $password = trim($_POST['password'] ?? '');

            if ($email === '' || $password === '') {
                $error = 'Veuillez remplir tous les champs !';
            } else {
                $user = $this->userModel->login($email);

                if ($user && password_verify($password, $user['password'])) {
                    $_SESSION['user'] = $email;
                    header('Location: chat.php');
                    exit;
                } else {
                    $error = 'Adresse mail ou mot de passe incorrect !';
                }
            }
        }

        require_once __DIR__ . '/../views/loginPage.php';
    }

    public function registerPage()
    {
        session_start();
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $email = trim($_POST['email'] ?? '');
            $password1 = trim($_POST['password1'] ?? '');
            $password2 = trim($_POST['password2'] ?? '');

            if ($email === '' || $password1 === '' || $password2 === '') {
                $error = 'Veuillez remplir tous les champs !';
            } elseif ($password1 !== $password2) {
                $error = 'Les mots de passe ne sont pas identiques !';
            } elseif ($this->userModel->emailExists($email)) {
                $error = 'Cette adresse mail est déjà utilisée !';
            } else {
                $hashedPassword = password_hash($password1, PASSWORD_DEFAULT);
                $this->userModel->register($email, $hashedPassword);

                $_SESSION['message'] = "Votre compte a bien été créé !";
                header('Location: login.php');
                exit;
            }
        }

        require_once __DIR__ . '/../views/registerPage.php';
    }
}

