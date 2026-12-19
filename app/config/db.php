<?php 
    class db {
        private $host = "localhost";
        private $user = "root";
        private $pass = "";
        private $database = "devshowcase";

        public $conn;

        public function conectar() {
            try {
                $this->conn = new PDO('mysql:host=' . $this->host . ';dbname=' . $this->database . ';charset=utf8mb4' , $this->user , $this->pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);

                return $this->conn;
            } catch (PDOException $e) {
                error_log("Erro: X001 (Conexão): " . $e->getMessage());
                throw $e;
            }
        }
    }
?>