<?php 
    require_once "/Dev-Showcase/app/controller/usuarioController.php";
    $usuarioController = new UsuarioController();


    $acao = $_GET["acao"];
    switch ($acao) {
        case "register":
            $usuarioController->registrar($_POST['nome'] ?? "", $_POST['nickname'] ?? "", $_POST['email'] ?? "", $_POST['senha']) ?? "";        
            break;
        case "login":
            
            break;
        default:
            echo "Ação inválida!";
            break;
    }
?>