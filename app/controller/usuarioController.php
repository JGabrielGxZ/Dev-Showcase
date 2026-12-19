<?php 
    require_once __DIR__ . "/../model/usuarioModel.php";
    class UsuarioController {
        private $usuarioModel;
        public function __construct() {
            $this->usuarioModel = new UsuarioModel();
        }

        public function registrar($nome, $nickname, $email, $senha) {
            $nome = trim($nome);
            $nickname = trim($nickname);
            $email = trim($email);
            $senha = trim($senha);

            if (!empty($nome) || !empty($nickname) || !empty($email) || !empty($senha)) {
                $resultado = $this->usuarioModel->registrarNoBanco($nome, $nickname, $email, $senha);
                
                if ($resultado === true) {
                    header("/Dev-showcase/app/view/login.php");
                    exit;
                }
            }
        }
    }
?>