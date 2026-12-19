<?php 
    require_once __DIR__ . "/../model/usuarioModel.php";
    require_once __DIR__ . "../validation/usuarioValidator.php";
    class UsuarioController {
        private $usuarioModel;
        public function __construct() {
            $this->usuarioModel = new UsuarioModel();
        }

        public function registrar($nome, $nickname, $email, $senha, $confirmar) {
            $nome = trim($nome);
            $senha = trim($senha);
            $nickname = strtolower(trim($nickname));
            $email = strtolower(trim($email));
            $confirmar = trim($confirmar);


            $erro = UsuarioValidator::validarRegistro($nome, $nickname, $email, $senha, $confirmar);

            if ($erro !== null) {
                $this->voltarComErro($erro, "register");
            }

            $resultado = $this->usuarioModel->registrarNoBanco($nome, $nickname, $email, $senha);
                
            if ($resultado === true) {
                $_SESSION["sucesso"] = "Usuário cadastrado!";
                header("Location: /Dev-Showcase/app/view/login.php");
                exit;
            }
        }

        private function voltarComErro($mensagem, $pagina) {
            $_SESSION["erro"] = $mensagem;
            header("Location: /Dev-Showcase/app/view/" . $pagina . ".php");
        }
    }
?>