<?php 
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (!isset($_SESSION["usuario_id"])) {
        header("Location: /Dev-Showcase/app/view/landing.php");
        exit;
    } else {
        header("Location: /Dev-Showcase/app/view/home.php");
    }

    


?>