<?php
/*
 * Página "Sobre Nós": apresenta o projeto e os três elementos do grupo.
 * Não precisa de variáveis do Controller (só de $categories para o menu).
 */
$pageTitle = 'Sobre Nós';
$pageDescription = 'Conheça o Jornal Online e a equipa que o desenvolveu.';

require __DIR__ . '/../layouts/header.php';
?>

<header class="search-header">
    <h1>Sobre o Jornal Online</h1>
    <p>Um jornal informativo desenvolvido em PHP com o padrão MVC.</p>
</header>

<section class="info-box">
    <h2>Quem somos?</h2>

    <p>
        O Jornal Online é uma plataforma informativa desenvolvida no âmbito da unidade
        curricular de Programação Web, na Escola Superior de Tecnologia e Gestão do
        Instituto Politécnico de Viana do Castelo.
    </p>

    <p>
        O nosso objetivo é disponibilizar notícias organizadas por categorias, permitindo
        aos leitores pesquisar e consultar facilmente os conteúdos, em computador, tablet
        ou telemóvel.
    </p>
</section>

<section aria-labelledby="equipa-titulo">
    <h2 class="section-title" id="equipa-titulo">Equipa de desenvolvimento</h2>

    <div class="team-grid">

        <article class="team-card">
            <h3 class="team-card__name">Igor Brito</h3>
            <p class="team-card__role">Estrutura MVC, autenticação e administração</p>
            <p class="team-card__text">Core da aplicação, rotas, controllers, sessões e painel administrativo.</p>
        </article>

        <article class="team-card">
            <h3 class="team-card__name">Paulo Monteiro</h3>
            <p class="team-card__role">Base de dados, Models e gestão de conteúdos</p>
            <p class="team-card__text">Base de dados MySQL, ligação MySQLi e CRUD de notícias e categorias.</p>
        </article>

        <article class="team-card">
            <h3 class="team-card__name">Keila Santos</h3>
            <p class="team-card__role">Interface pública, design e experiência do utilizador</p>
            <p class="team-card__text">Views, CSS responsivo, JavaScript e páginas públicas do jornal.</p>
        </article>

    </div>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>