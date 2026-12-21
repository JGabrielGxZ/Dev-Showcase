<?php 
    class UsuarioValidator {

        const NOME_MAX = 150;
        const NICKNAME_MIN = 3;
        const NICKNAME_MAX = 30;
        const EMAIL_MAX = 254;
        const EMAIL_MIN = 5;
        const SENHA_MIN = 8;
        const SENHA_MAX = 72;

        public static function validarRegistro($nome, $nickname, $email, $senha, $confirmar) {
            
            // ---------- Nome ----------
            if (empty($nome)) {
                return ["campo" => "nome", "mensagem" => "Nome não pode ser vazio!"];
            }

            if (mb_strlen($nome)< 2) {
                return ["campo" => "nome" , "mensagem" => "Nome muito curto (mínimo: 2 caracteres)"];
            }

            if (mb_strlen($nome) > self::NOME_MAX) {
                return ["campo" => "nome", "mensagem" => "Nome muito grande (máximo: " . self::NOME_MAX . " caracteres)"];
            }

            // ---------- Nickname ----------

            if (empty($nickname)) {
                return ["campo" => "nickname", "mensagem" => "Nome de Usuário não pode ser vazio!"];
            }

            if (mb_strlen($nickname) < self::NICKNAME_MIN) {
                return ["campo" => "nickname", "mensagem" => "Nickname muito curto (mínimo: " . self::NICKNAME_MIN . " caracteres)"];
            }

            if (mb_strlen($nickname) > self::NICKNAME_MAX) {
                return ["campo" => "nickname", "mensagem" => "Nickname muito grande (máximo: " . self::NICKNAME_MAX . " caracteres)"];
            }

            if (!preg_match('/^[a-z0-9][a-z0-9._-]*[a-z0-9]$/', $nickname)) {
               return ["campo" => "nickname", "mensagem" => "O Nickname só pode ter letras, números, ponto, hífen e underscore, e não pode começar nem terminar com símbolo"];
            }

            // ---------- E-mail ----------

            if (empty($email)) {
                return ["campo" => "email", "mensagem" => "Email não pode ser vazio!"];
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return ["campo" => "email", "mensagem" => "E-mail Inválido"];
            }

            if (mb_strlen($email) < self::EMAIL_MIN ) {
                return ["campo" => "email", "mensagem" => "E-mail muito curto (mínimo: " . self::EMAIL_MIN . " caracteres)"];
            }

            if (mb_strlen($email) > self::EMAIL_MAX) {
                return ["campo" => "email", "mensagem" => "E-mail muito grande (máximo: " . self::EMAIL_MAX . " caracteres)"];
            }
            
            // ---------- Senha ----------

            if (empty($senha)) {
                return ["campo" => "senha", "mensagem" => "Senha não pode ser vazia!"];
            }

            if (strlen($senha) > self::SENHA_MAX) {
                return ["campo" => "senha", "mensagem" => "Senha muito grande (máximo: " . self::SENHA_MAX . " caracteres)"];
            }

            if (mb_strlen($senha) < self::SENHA_MIN) {
                return ["campo" => "senha", "mensagem" => "Senha muito curta (mínimo: " . self::SENHA_MIN . " caracteres)"];
            }

            if (empty($confirmar)) {
                return ["campo" => "confirmar_senha", "mensagem" => "Confirme a senha"];
            }

            if ($senha !== $confirmar) {
                return ["campo" => "confirmar_senha", "mensagem" => "As senhas não são iguais"];
            }

            if (!preg_match('/[A-Za-z]/', $senha)) {
                return ["campo" => "senha", "mensagem" => "A senha precisa ter pelo menos uma letra"];
            }

            if (!preg_match('/[0-9]/', $senha)) {
                return ["campo" => "senha", "mensagem" => "A senha precisa ter pelo menos um número"];
            }

            if (strtolower($senha) === strtolower($nickname)) {
                return ["campo" => "senha", "mensagem" => "A Senha não pode ser igual ao Nickname"];
            }

            if (strtolower($senha) === strtolower($email)) {
                return ["campo" => "senha", "mensagem" =>"A Senha não pode ser igual ao E-mail"];
            }

            $comuns = ["12345678", "123456789", "87654321", "password", "qwerty123", "senha123", "abc12345"];
            
            if (in_array(strtolower($senha), $comuns)) {
                return ["campo" => "senha", "mensagem" => "Senha muito comum"];
            }

            return null;
        }
        
        public static function validarLogin($email, $senha) {
            if (empty($email)) {
                return ["campo"  => "email", "mensagem" => "E-mail não pode ser vazio!"];
            }

            if (empty($senha)) {
                return ["campo" => "senha", "mensagem" => "Senha não pode ser vazia!"];
            }

            return null;
        }
    }
?>