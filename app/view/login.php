<?php
    if (session_status() === PHP_SESSION_NONE) session_start();

    // Lê o que o Controller deixou na sessão e já limpa, para aparecer uma vez só
    $sucesso   = $_SESSION['sucesso'] ?? '';
    $erro      = $_SESSION['erro'] ?? '';
    $campoErro = $_SESSION['campo_erro'] ?? '';
    $antigo    = $_SESSION['antigo'] ?? [];
    unset($_SESSION['sucesso'], $_SESSION['erro'], $_SESSION['campo_erro'], $_SESSION['antigo']);

    function valor($antigo, $campo) { return htmlspecialchars($antigo[$campo] ?? ''); }
    function classeErro($campoErro, $campo) { return $campoErro === $campo ? ' invalido' : ''; }
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DevShowcase - Entrar</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;800&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/Dev-Showcase/public/css/auth.css">
</head>
<body>
<main class="auth">
    <aside class="brand">
        <a class="logo" href="/Dev-Showcase/app/view/landing.php">Dev<span>Showcase</span></a>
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
        <form class="form" action="/Dev-Showcase/app/routing.php?acao=login" method="post">
            <h1>Bem-vindo de volta</h1>
            <p class="lead">Entre para ver e publicar projetos.</p>

            <?php if ($sucesso !== ''): ?>
                <div class="alerta alerta-sucesso" role="status"><?= htmlspecialchars($sucesso) ?></div>
            <?php endif; ?>
            <?php if ($erro !== ''): ?>
                <div class="alerta alerta-erro" role="alert"><?= htmlspecialchars($erro) ?></div>
            <?php endif; ?>

            <label class="field<?= classeErro($campoErro, 'email') ?>">
                <span>E-mail</span>
                <input type="email" name="email" id="email" <?= $campoErro === 'email' ? 'autofocus' : '' ?> placeholder="ana@email.com" value="<?= valor($antigo, 'email') ?>" required>
            </label>
            <label class="field<?= classeErro($campoErro, 'senha') ?>">
                <span>Senha</span>
                <input type="password" name="senha" id="senha" <?= $campoErro === 'senha' ? 'autofocus' : '' ?> required>
            </label>

            <button class="btn" type="submit">Entrar</button>
            <p class="alt">Ainda não tem conta? <a href="/Dev-Showcase/app/view/register.php">Criar conta</a></p>
        </form>
    </section>
</main>
</body>
</html>
