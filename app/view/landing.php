<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dev Showcase — mostre o que você construiu</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;800&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/Dev-Showcase/public/css/landing.css">
</head>
<body>
<header class="nav">
  <a class="logo" href="#">Dev<span>Showcase</span></a>
  <nav>
    <a href="#projetos">Projetos</a>
    <a href="#perfil">Seu perfil</a>
    <a href="#comunidade">Comunidade</a>
  </nav>
  <div class="nav-actions">
    <a class="btn btn-ghost" href="/Dev-Showcase/app/view/login.php">Entrar</a>
    <a class="btn btn-primary" href="/Dev-Showcase/app/view/register.php">Criar conta</a>
  </div>
</header>

<main>
<section class="hero">
  <div class="hero-text">
    <h1>Seu projeto merece mais que uma pasta no computador.</h1>
    <p>Publique sites, circuitos, experimentos e protótipos com foto, vídeo e uma explicação. Receba curtidas, comentários e um link para colocar no currículo.</p>
    <div class="hero-cta">
      <a class="btn btn-primary btn-lg" href="/Dev-Showcase/app/view/register.php">Criar minha conta</a>
      <a class="btn btn-ghost btn-lg" href="#projetos">Ver como funciona</a>
    </div>
  </div>

  <div class="stack" aria-hidden="true">
    <article class="post p1" data-speed="0.06">
      <header><span class="avatar a-blue">AL</span><div><b>Ana Lima</b><small>há 2 h</small></div><span class="tag t-code">Código</span></header>
      <pre class="code"><i>const</i> app = <i>criarApp</i>({
  nome: "Agenda da turma",
  login: <b>true</b>
});</pre>
      <footer><span>♥ 48</span><span>💬 9</span></footer>
    </article>
    <article class="post p2" data-speed="-0.04">
      <header><span class="avatar a-yellow">BR</span><div><b>Bruno Reis</b><small>ontem</small></div><span class="tag t-elet">Eletrônica</span></header>
      <div class="media circuit"><span></span><span></span><span></span></div>
      <p>Estufa automática com Arduino e sensor de umidade.</p>
      <footer><span>♥ 112</span><span>💬 21</span></footer>
    </article>
    <article class="post p3" data-speed="0.1">
      <header><span class="avatar a-green">CS</span><div><b>Carla Souza</b><small>3 dias</small></div><span class="tag t-quim">Química</span></header>
      <div class="media flask"></div>
      <p>Indicador de pH feito com repolho roxo.</p>
      <footer><span>♥ 76</span><span>💬 14</span></footer>
    </article>
  </div>
</section>

<section class="section" id="projetos">
  <div class="section-head reveal">
    <h2>Qualquer projeto cabe aqui.</h2>
    <p>Não é só para quem programa. Se você fez, montou ou testou, pode mostrar.</p>
  </div>
  <div class="kinds">
    <div class="kind reveal k-code"><h3>Código</h3><p>Sites, apps, jogos e scripts, com link para o repositório e para o projeto no ar.</p></div>
    <div class="kind reveal k-elet"><h3>Eletrônica</h3><p>Montagens, esquemas e vídeos do protótipo funcionando.</p></div>
    <div class="kind reveal k-quim"><h3>Química</h3><p>Experimentos, resultados e o passo a passo para outros repetirem.</p></div>
  </div>
</section>

<section class="section split" id="perfil">
  <div class="reveal">
    <h2>Um link só, direto no seu currículo.</h2>
    <p>Cada pessoa tem uma página pública com todos os projetos. Quem recebe seu currículo clica e vê o que você realmente fez.</p>
    <ul class="checks">
      <li>Endereço curto e fácil de lembrar</li>
      <li>Projetos organizados do mais recente ao mais antigo</li>
      <li>Funciona no celular e no computador</li>
    </ul>
  </div>
  <div class="profile reveal" aria-hidden="true">
    <div class="url">devshowcase.com/<b>ana-lima</b></div>
    <div class="profile-top"><span class="avatar a-blue big">AL</span><div><b>Ana Lima</b><small>Estudante de Informática · 12 projetos</small></div></div>
    <div class="thumbs"><i></i><i></i><i></i><i></i><i></i><i></i></div>
  </div>
</section>

<section class="section" id="comunidade">
  <div class="section-head reveal">
    <h2>Uma rede social, com foco em projetos.</h2>
  </div>
  <div class="features">
    <div class="feat reveal"><h3>Curtir e comentar</h3><p>Dê e receba opinião sobre cada projeto.</p></div>
    <div class="feat reveal"><h3>Seguir pessoas</h3><p>Acompanhe o que seus colegas estão criando.</p></div>
    <div class="feat reveal"><h3>Mensagens</h3><p>Converse com amigos e combine projetos juntos.</p></div>
    <div class="feat reveal"><h3>Feed</h3><p>Descubra projetos novos todos os dias.</p></div>
  </div>
</section>

<section class="final reveal">
  <h2>Publique seu primeiro projeto hoje.</h2>
  <a class="btn btn-yellow btn-lg" href="/Dev-Showcase/app/view/register.php">Criar minha conta</a>
</section>
</main>

<footer class="foot"><span>Dev Showcase</span><span>Feito por estudantes, para estudantes.</span></footer>
<script src="/Dev-Showcase/public/js/landing.js"></script>
</body>
</html>
