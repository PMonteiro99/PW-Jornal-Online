<?php
/*
 * Página "Sobre Nós": apresenta o projeto e os três elementos do grupo.
 * Não precisa de variáveis do Controller (só de $categories para o menu).
 */
$pageTitle = 'Sobre Nós';
$pageDescription = 'Conheça o Jornal Online e a equipa que o desenvolveu.';

require __DIR__ . '/../layouts/header.php';
?>

<header class="page-intro">
    <p class="kicker kicker--muted">Sobre nós</p>
    <h1 class="page-intro__title">Sobre o Jornal Online</h1>
    <p class="page-intro__count">Um jornal informativo desenvolvido em PHP com o padrão MVC.</p>
</header>

<section class="about">
    <div class="row g-4 g-lg-5">

        <div class="col-lg-4">
            <h2 class="about__heading">Quem somos?</h2>
        </div>

        <div class="col-lg-8">
            <div class="article-content about__text">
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
            </div>
        </div>

    </div>
</section>

<section class="section-block" aria-labelledby="equipa-titulo">
    <header class="section-head">
        <h2 class="section-head__title" id="equipa-titulo">Equipa de desenvolvimento</h2>
        <span class="section-head__note">Ficha técnica</span>
    </header>

    <div class="row row-cols-1 row-cols-md-3 g-0 colophon">

        <div class="col">
            <article class="colophon__member">
                <h3 class="colophon__name">Paulo Monteiro</h3>
                <p class="colophon__role">Estrutura MVC, autenticação e administração</p>
                <p class="colophon__desc">Core da aplicação, rotas, controllers, sessões e painel administrativo.</p>
            </article>
        </div>

        <div class="col">
            <article class="colophon__member">
                <h3 class="colophon__name">Igor Brito</h3>
                <p class="colophon__role">Base de dados, Models e gestão de conteúdos</p>
                <p class="colophon__desc">Base de dados MySQL, ligação MySQLi e CRUD de notícias e categorias.</p>
            </article>
        </div>

        <div class="col">
            <article class="colophon__member">
                <h3 class="colophon__name">Keila Santos</h3>
                <p class="colophon__role">Interface pública, design e experiência do utilizador</p>
                <p class="colophon__desc">Views, Bootstrap, CSS e páginas públicas do jornal.</p>
            </article>
        </div>

    </div>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
