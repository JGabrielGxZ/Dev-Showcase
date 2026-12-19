<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DevShowcase - Registro</title>
</head>
<body>
    <center>
        <form action="/Dev-Showcase/app/routing.php?acao=register" method="post">
            <h1>DevShowcase</h1>
            <h3>Faça já o seu registro! é rápido e fácil</h3>
            <input type="text" name="nome" id="nome" placeholder="Digite aqui Seu Nome Completo!" required >
            <br>
            <input type="text" name="nickname" id="nickname" placeholder="Digite aqui Seu Nome de Usuário!" required>
            <br>
            <input type="email" name="email" id="email" placeholder="Digite aqui Seu Email!" required>
            <br>
            <input type="password" name="senha" id="senha" placeholder="Digite aqui Sua Senha!" required minlength="6">
            <h6>mínimo 6 caracteres para a senha</h6>
            <button type="submit">Registrar-se</button>
        </form>
    </center>
</body>
</html>