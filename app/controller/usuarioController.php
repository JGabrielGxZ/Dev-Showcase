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

        public function login($email, $senha) {
            $email = strtolower(trim($email));
            $senha = trim($senha);

            $_SESSION["antigo"] = ["email" => $email];

            $erro = UsuarioValidator::validarLogin($email, $senha);

            if ($erro !== null) {
                $this->voltarComErro($erro['mensagem'], "login", $erro['campo']);
            }

            $usuario = $this->usuarioModel->buscarEmailNoBanco($email);

            if ($usuario && password_verify($senha, $usuario["senha"])) {
                session_regenerate_id(true);
                unset($_SESSION["antigo"]);
                $_SESSION["usuario_id"] = $usuario["id"];
                $_SESSION["usuario_nome"] = $usuario["nome"];
                $_SESSION["usuario_nickname"] = $usuario["nickname"];
                $_SESSION["usuario_email"] = $usuario["email"];
                header("Location: /Dev-Showcase/app/view/home.php");
                exit;    
            }

            $this->voltarComErro("E-mail ou senha estão incorretos!", "login", null);
        }

        public function logout() {
            if (session_status() === PHP_SESSION_ACTIVE) {
                session_unset();
                session_destroy();
            }
            
            header("Location: /Dev-Showcase/app/view/landing.php");
            exit;
        }

        private function voltarComErro($mensagem, $pagina, $campo) {
            $_SESSION["erro"] = $mensagem;
            $_SESSION["campo_erro"] = $campo;
            header("Location: /Dev-Showcase/app/view/" . $pagina . ".php");
            exit;
        }
    }
?>