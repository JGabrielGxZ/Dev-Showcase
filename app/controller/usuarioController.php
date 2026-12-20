<?php 
    require_once __DIR__ . "/../model/usuarioModel.php";
    require_once __DIR__ . "/../validation/usuarioValidator.php";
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

            $_SESSION["antigo"] = ["nome" => $nome, "nickname" => $nickname, "email" => $email];


            $erro = UsuarioValidator::validarRegistro($nome, $nickname, $email, $senha, $confirmar);

            if ($erro !== null) {
                $this->voltarComErro($erro['mensagem'], "register", $erro['campo']);
            }

            if ($this->usuarioModel->emailExiste($email)) {
                $this->voltarComErro("Esse E-mail já está cadastrado em outra conta", "register", "email");
            }

            if ($this->usuarioModel->nicknameExiste($nickname)) {
                $this->voltarComErro("Esse nickname já está em uso", "register", "nickname");
            }

            $resultado = $this->usuarioModel->registrarNoBanco($nome, $nickname, $email, $senha);
                
            if ($resultado === true) {
                $_SESSION["sucesso"] = "Usuário cadastrado!";
                unset($_SESSION["antigo"]);
                header("Location: /Dev-Showcase/app/view/login.php");
                exit;
            }

            $this->voltarComErro("Não foi possível cadastrar o usuário. Tente novamente", "register", null);
        }

        private function voltarComErro($mensagem, $pagina, $campo) {
            $_SESSION["erro"] = $mensagem;
            $_SESSION["campo_erro"] = $campo;
            header("Location: /Dev-Showcase/app/view/" . $pagina . ".php");
            exit;
        }
    }
?>