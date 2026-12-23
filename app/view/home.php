<?php 
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (!isset($_SESSION["usuario_id"])) {
        header("Location: /Dev-Showcase/app/view/login.php");
        exit;
    }

    $nome     = $_SESSION["usuario_nome"] ?? "";
    $nickname = $_SESSION["usuario_nickname"] ?? "";
    $primeiro = explode(" ", $nome)[0];
    $iniciais = mb_strtoupper(mb_substr($nome, 0, 1));

    // PROJETOS DE EXEMPLO: depois troque por dados vindos do banco
    $projetos = [
        ["autor" => "Ana Lima", "nick" => "ana-lima", "cor" => "a-blue", "tipo" => "Código", "tempo" => "há 2 h",
         "titulo" => "Agenda da turma", "texto" => "Site em PHP onde a turma organiza provas e trabalhos, com login e avisos.",
         "midia" => "code", "likes" => 48, "coment" => 9],
        ["autor" => "Bruno Reis", "nick" => "bruno-reis", "cor" => "a-yellow", "tipo" => "Eletrônica", "tempo" => "ontem",
         "titulo" => "Estufa automática", "texto" => "Arduino com sensor de umidade que liga a bomba d'água sozinho. Vídeo da montagem no projeto.",
         "midia" => "circuit", "likes" => 112, "coment" => 21],
        ["autor" => "Carla Souza", "nick" => "carla-souza", "cor" => "a-green", "tipo" => "Química", "tempo" => "3 dias",
         "titulo" => "Indicador de pH com repolho roxo", "texto" => "Teste caseiro com o suco do repolho: cada cor mostra o pH de um líquido.",
         "midia" => "flask", "likes" => 76, "coment" => 14],
    ];
    $classeTipo = ["Código" => "t-code", "Eletrônica" => "t-elet", "Química" => "t-quim"];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DevShowcase - Início</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;800&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/Dev-Showcase/public/css/home.css">
</head>
<body>
<header class="top">
    <a class="logo" href="/Dev-Showcase/app/view/home.php">Dev<span>Showcase</span></a>
    <input class="busca" type="search" placeholder="Buscar projetos e pessoas" aria-label="Buscar">
    <a class="btn btn-primary" href="#">+ Novo projeto</a>
    <a class="sair" href="/Dev-Showcase/app/routing.php?acao=logout">Sair</a>
</header>

<div class="layout">
    <aside class="lado">
        <section class="card perfil">
            <span class="avatar a-blue grande"><?= htmlspecialchars($iniciais) ?></span>
            <b><?= htmlspecialchars($nome) ?></b>
            <small>@<?= htmlspecialchars($nickname) ?></small>
            <div class="link-perfil">devshowcase.com/<b><?= htmlspecialchars($nickname) ?></b></div>
            <div class="numeros"><span><b>0</b> projetos</span><span><b>0</b> seguidores</span></div>
        </section>
        <nav class="card menu">
            <a class="ativo" href="#">Início</a>
            <a href="#">Explorar</a>
            <a href="#">Meus projetos</a>
            <a href="#">Mensagens</a>
            <a href="#">Salvos</a>
        </nav>
    </aside>

    <main class="feed">
        <section class="card compor">
            <span class="avatar a-blue"><?= htmlspecialchars($iniciais) ?></span>
            <div>
                <p>O que você construiu, <?= htmlspecialchars($primeiro) ?>?</p>
                <div class="chips">
                    <a class="tag t-code" href="#">Código</a>
                    <a class="tag t-elet" href="#">Eletrônica</a>
                    <a class="tag t-quim" href="#">Química</a>
                    <a class="tag t-outro" href="#">Outro</a>
                </div>
            </div>
            <a class="btn btn-primary" href="#">Publicar</a>
        </section>

        <p class="aviso">Projetos de exemplo, para você ver como o feed vai ficar.</p>

        <?php foreach ($projetos as $p): ?>
        <article class="card post">
            <header>
                <span class="avatar <?= $p["cor"] ?>"><?= mb_strtoupper(mb_substr($p["autor"], 0, 1)) ?></span>
                <div><b><?= htmlspecialchars($p["autor"]) ?></b><small>@<?= htmlspecialchars($p["nick"]) ?> · <?= $p["tempo"] ?></small></div>
                <span class="tag <?= $classeTipo[$p["tipo"]] ?>"><?= $p["tipo"] ?></span>
            </header>
            <h2><?= htmlspecialchars($p["titulo"]) ?></h2>
            <p><?= htmlspecialchars($p["texto"]) ?></p>
            <?php if ($p["midia"] === "code"): ?>
                <pre class="code"><i>const</i> app = <i>criarApp</i>({
  nome: "<?= htmlspecialchars($p["titulo"]) ?>",
  login: <b>true</b>
});</pre>
            <?php elseif ($p["midia"] === "circuit"): ?>
                <div class="media circuit"><span></span><span></span><span></span></div>
            <?php else: ?>
                <div class="media flask"></div>
            <?php endif; ?>
            <footer>
                <button class="acao curtir" type="button" aria-pressed="false"><span class="ico">♡</span> <span class="n"><?= $p["likes"] ?></span></button>
                <button class="acao" type="button">💬 <?= $p["coment"] ?></button>
                <button class="acao" type="button">Compartilhar</button>
            </footer>
        </article>
        <?php endforeach; ?>
    </main>

    <aside class="lado direita">
        <section class="card">
            <h3>Em alta esta semana</h3>
            <ul class="lista">
                <li><a href="#">#arduino</a><small>34 projetos</small></li>
                <li><a href="#">#php</a><small>29 projetos</small></li>
                <li><a href="#">#quimica-verde</a><small>12 projetos</small></li>
            </ul>
        </section>
        <section class="card">
            <h3>Para seguir</h3>
            <ul class="lista">
                <li><span class="avatar a-green">C</span><div><b>Carla Souza</b><small>Química</small></div><button class="seguir" type="button">Seguir</button></li>
                <li><span class="avatar a-yellow">B</span><div><b>Bruno Reis</b><small>Eletrônica</small></div><button class="seguir" type="button">Seguir</button></li>
            </ul>
        </section>
    </aside>
</div>
<script src="/Dev-Showcase/public/js/home.js" defer></script>
</body>
</html>
