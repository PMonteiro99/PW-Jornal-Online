<?php
/*
 * Página "Sobre Nós" (Bootstrap): apresenta o projeto e os três elementos do grupo.
 * Não precisa de variáveis do Controller (só de $categories para o menu).
 */
$pageTitle = 'Sobre Nós';
$pageDescription = 'Conheça o Jornal Online e a equipa que o desenvolveu.';

require __DIR__ . '/../layouts/header.php';
?>

<header class="page-header">
    <h1>Sobre o Jornal Online</h1>
    <p class="text-body-secondary mb-0">Um jornal informativo desenvolvido em PHP com o padrão MVC.</p>
</header>

<section class="card shadow-sm mb-5">
    <div class="card-body p-4">
        <h2 class="h4">Quem somos?</h2>

        <p>
            O Jornal Online é uma plataforma informativa desenvolvida no âmbito da unidade
            curricular de Programação Web, na Escola Superior de Tecnologia e Gestão do
            Instituto Politécnico de Viana do Castelo.
        </p>

        <p class="mb-0">
            O nosso objetivo é disponibilizar notícias organizadas por categorias, permitindo
            aos leitores pesquisar e consultar facilmente os conteúdos, em computador, tablet
            ou telemóvel.
        </p>
    </div>
</section>

<section aria-labelledby="equipa-titulo">
    <h2 class="h3 section-title" id="equipa-titulo">Equipa de desenvolvimento</h2>

    <div class="row row-cols-1 row-cols-md-3 g-4">

        <div class="col">
            <article class="card h-100 shadow-sm border-top border-danger border-4">
                <div class="card-body">
                    <h3 class="card-title h5">Igor Brito</h3>
                    <p class="fw-semibold text-primary">Estrutura MVC, autenticação e administração</p>
                    <p class="card-text text-body-secondary mb-0">Core da aplicação, rotas, controllers, sessões e painel administrativo.</p>
                </div>
            </article>
        </div>

        <div class="col">
            <article class="card h-100 shadow-sm border-top border-danger border-4">
                <div class="card-body">
                    <h3 class="card-title h5">Paulo Monteiro</h3>
                    <p class="fw-semibold text-primary">Base de dados, Models e gestão de conteúdos</p>
                    <p class="card-text text-body-secondary mb-0">Base de dados MySQL, ligação MySQLi e CRUD de notícias e categorias.</p>
                </div>
            </article>
        </div>

        <div class="col">
            <article class="card h-100 shadow-sm border-top border-danger border-4">
                <div class="card-body">
                    <h3 class="card-title h5">Keila Santos</h3>
                    <p class="fw-semibold text-primary">Interface pública, design e experiência do utilizador</p>
                    <p class="card-text text-body-secondary mb-0">Views, Bootstrap, CSS e páginas públicas do jornal.</p>
                </div>
            </article>
        </div>

    </div>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>