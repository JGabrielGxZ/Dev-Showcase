<?php 
    session_start();
    require_once __DIR__ . "/controller/usuarioController.php";
    


    $acao = $_GET["acao"] ?? "";

    try {
        $usuarioController = new UsuarioController();

        switch ($acao) {
        case "register":
            $usuarioController->registrar($_POST['nome'] ?? "", $_POST['nickname'] ?? "", $_POST['email'] ?? "", $_POST['senha'] ?? "", $_POST['confirmar_senha'] ?? "");        
            break;
        case "login":
            $usuarioController->login($_POST['email']  ?? "", $_POST['senha'] ?? "");
            break;
        case "logout":
            $usuarioController->logout();
        default:
            echo "Ação inválida!";
            break;
        }
    } catch (PDOException $e) {
        error_log("ERRO: X003 (Sistema): " . $e->getMessage());
        $_SESSION["erro"] = "O sistema está indisponível no momento. Tente novamente em alguns minutos.";
        $pagina = ($acao === "login") ? "login" : "register";
        header("Location: /Dev-Showcase/app/view/" . $pagina . ".php");
        exit;
    }
    
?>