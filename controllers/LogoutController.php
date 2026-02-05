<?php

    class LogoutController {

        public function logout() {
            
            session_start();

            $_SESSION = [];

            session_regenerate_id(true);

            header("Location: login.php");
            exit;
        }
    }

?>