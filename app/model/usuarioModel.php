<?php 
    require_once __DIR__ . "/../config/db.php";
    class UsuarioModel {

        private $conn;
        public function __construct() {
            $db = new db();
            $this->conn = $db->conectar();
        }

        public function registrarNoBanco($nome, $nickname, $email, $senha) {
            try {
                $sql = "INSERT INTO usuario(nome, nickname, email, senha) VALUES (?, ?, ?, ?)";
                $stmt = $this->conn->prepare($sql);
                $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
                return $stmt->execute([$nome, $nickname, $email, $senhaHash]);
            } catch (PDOException $e) {
                error_log("ERRO: X002 (Cadastro): " . $e->getMessage());
                return false;
            }

        }
    }
?>