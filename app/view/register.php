<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DevShowcase - Registro</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;800&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/Dev-Showcase/public/css/auth.css">
</head>
<body>
<main class="auth">
    <aside class="brand">
        <a class="logo" href="/Dev-Showcase/">Dev<span>Showcase</span></a>
        <div>
            <h2>Seu projeto merece ser visto.</h2>
            <p>Publique código, circuitos e experimentos. Receba curtidas e comentários, e leve um link para o seu currículo.</p>
        </div>
        <div class="mini" aria-hidden="true">
            <header><span class="av">CS</span><div><b>Carla Souza</b><small>3 dias</small></div></header>
            <div class="shot"></div>
            <footer><span>♥ 76</span><span>💬 14</span></footer>
        </div>
    </aside>

    <section class="panel">
        <form class="form" action="/Dev-Showcase/app/routing.php?acao=register" method="post">
            <h1>Crie sua conta</h1>
            <p class="lead">É rápido e fácil. Em poucos minutos você publica seu primeiro projeto.</p>

            <?php if (!empty($_SESSION['erro'])): ?>
                <div class="alerta alerta-erro" role="alert"><?= htmlspecialchars($_SESSION['erro']) ?></div>
                <?php unset($_SESSION['erro']); ?>
            <?php endif; ?>

            <label class="field">
                <span>Nome completo</span>
                <input type="text" name="nome" id="nome" placeholder="Ana Lima" required>
            </label>
            <label class="field">
                <span>Nome de usuário</span>
                <input type="text" name="nickname" id="nickname" placeholder="ana-lima" required>
            </label>
            <label class="field">
                <span>E-mail</span>
                <input type="email" name="email" id="email" placeholder="ana@email.com" required>
            </label>
            <label class="field">
                <span>Senha</span>
                <input type="password" name="senha" id="senha" required minlength="8" maxlength="72">
                <small class="hint">Mínimo de 8 caracteres, com letras e números.</small>
            </label>
            <label class="field">
                <span>Confirmar senha</span>
                <input type="password" name="confirmar_senha" id="confirmar_senha" required minlength="8" maxlength="72">
            </label>

            <button class="btn" type="submit">Registrar-se</button>
            <p class="alt">Já tem conta? <a href="/Dev-Showcase/app/view/login.php">Entrar</a></p>
        </form>
    </section>
</main>
</body>
</html>
