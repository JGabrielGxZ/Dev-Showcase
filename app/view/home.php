<?php 
    if (!isset($_SESSION["usuario_id"])) {
        header("Location: /Dev-Showcase/app/view/login.php");
        exit;
    }
?>