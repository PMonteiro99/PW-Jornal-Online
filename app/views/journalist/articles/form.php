<?php
/*
 * Área do jornalista — formulário de criação e de edição de uma notícia.
 *
 * Variáveis enviadas pelo Controller:
 *   $articleId  (int|null)     ID da notícia a editar (null ao criar)
 *   $old        (array)        valores do formulário (title, summary, content, category)
 *   $errors     (array)        erros por campo, no formato [campo => mensagem]
 *   $error      (string|null)  erro geral do formulário
 *   $categories (array)        objetos Category
 *   $csrfToken  (string)       token CSRF
 */
$isEdit = !empty($articleId);
$pageTitle = $isEdit ? 'Editar notícia' : 'Nova notícia';

require __DIR__ . '/../../layouts/panel-header.php';

$old = $old ?? [];
$errors = $errors ?? [];
$categories = $categories ?? [];
$action = $isEdit ? 'jornalista/noticias/editar' : 'jornalista/noticias/criar';
?>

<nav class="breadcrumb" aria-label="Caminho de navegação">
    <a href="<?= url('jornalista') ?>">Painel</a>
    <span aria-hidden="true">/</span>
    <a href="<?= url('jornalista/noticias') ?>">As minhas notícias</a>
    <span aria-hidden="true">/</span>
    <span><?= $isEdit ? 'Editar' : 'Nova' ?></span>
</nav>

<header class="page-head">
    <div>
        <p class="eyebrow">Redação</p>
        <h1 class="page-head__title"><?= e($pageTitle) ?></h1>
        <p class="page-head__text">
            <?= $isEdit
                ? 'Altera o título, o texto ou a categoria da notícia. Ao guardar, a notícia volta a aguardar aprovação.'
                : 'Depois de submetida, a notícia fica pendente até ser aprovada por um administrador.' ?>
        </p>
    </div>
</header>

<?php if (($status ?? null) === Article::STATUS_REJECTED): ?>
    <div class="alert alert--warning" role="status">
        Esta notícia foi rejeitada por um administrador. Revê o conteúdo e guarda para a voltares a submeter.
    </div>
<?php endif; ?>

<?php if (!empty($error)): ?>
    <div class="alert alert--error" role="alert"><?= e($error) ?></div>
<?php elseif (!empty($errors)): ?>
    <div class="alert alert--error" role="alert">
        <p class="alert__title">Corrige os campos assinalados e tenta novamente:</p>
        <ul class="alert__list">
            <?php foreach ($errors as $field => $message): ?>
                <li><a href="#<?= e($field) ?>"><?= e($message) ?></a></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form action="<?= url($action) ?>" method="POST" class="form compose" enctype="multipart/form-data" novalidate>

    <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">

    <?php if ($isEdit): ?>
        <input type="hidden" name="id" value="<?= (int) $articleId ?>">
    <?php endif; ?>

    <!-- Texto da notícia -->
    <section class="panel-card compose__main" aria-label="Texto da notícia">

        <div class="form-group">
            <label for="title" class="form-label">Título</label>
            <input type="text" id="title" name="title"
                   class="form-input form-input--headline<?= isset($errors['title']) ? ' is-invalid' : '' ?>"
                   <?= isset($errors['title']) ? 'aria-invalid="true" aria-describedby="title-erro"' : '' ?>
                   value="<?= e($old['title'] ?? '') ?>"
                   maxlength="255" required>
            <?php if (isset($errors['title'])): ?>
                <p class="form-error" id="title-erro"><?= e($errors['title']) ?></p>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="summary" class="form-label">Resumo <span class="muted">(opcional)</span></label>
            <textarea id="summary" name="summary" rows="3"
                      class="form-input form-input--standfirst<?= isset($errors['summary']) ? ' is-invalid' : '' ?>"
                      <?= isset($errors['summary']) ? 'aria-invalid="true" aria-describedby="summary-erro"' : 'aria-describedby="summary-ajuda"' ?>
                      maxlength="500"><?= e($old['summary'] ?? '') ?></textarea>
            <?php if (isset($errors['summary'])): ?>
                <p class="form-error" id="summary-erro"><?= e($errors['summary']) ?></p>
            <?php else: ?>
                <p class="form-hint" id="summary-ajuda">Se ficar vazio, é usado o início do conteúdo.</p>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="content" class="form-label">Conteúdo</label>
            <textarea id="content" name="content" rows="12"
                      class="form-input form-input--reading<?= isset($errors['content']) ? ' is-invalid' : '' ?>"
                      <?= isset($errors['content']) ? 'aria-invalid="true" aria-describedby="content-erro"' : 'aria-describedby="content-ajuda"' ?>
                      required><?= e($old['content'] ?? '') ?></textarea>
            <?php if (isset($errors['content'])): ?>
                <p class="form-error" id="content-erro"><?= e($errors['content']) ?></p>
            <?php else: ?>
                <p class="form-hint" id="content-ajuda">Separa os parágrafos com uma linha em branco.</p>
            <?php endif; ?>
        </div>

    </section>

    <!-- Classificação e submissão -->
    <aside class="compose__side">
        <section class="panel-card compose__box" aria-label="Publicação">

            <div class="form-group">
                <label for="category" class="form-label">Categoria</label>
                <select id="category" name="category"
                        class="form-input<?= isset($errors['category']) ? ' is-invalid' : '' ?>"
                        <?= isset($errors['category']) ? 'aria-invalid="true" aria-describedby="category-erro"' : '' ?>
                        required>
                    <option value="">Escolhe uma categoria</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= $category->getId() ?>"
                            <?= (string) $category->getId() === (string) ($old['category'] ?? '') ? 'selected' : '' ?>>
                            <?= e($category->getName()) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors['category'])): ?>
                    <p class="form-error" id="category-erro"><?= e($errors['category']) ?></p>
                <?php endif; ?>
            </div>


                        <div class="form-group">
                <label for="image" class="form-label">Imagem <span class="muted">(opcional)</span></label>

                <?php if (article_image_exists($old['image'] ?? null)): ?>
                    <img src="<?= e(image_url($old['image'])) ?>" alt="Imagem atual da notícia" class="form-preview" id="image-preview" data-atual="<?= e(image_url($old['image'])) ?>" data-fallback>
                <?php else: ?>
                    <?php if (!empty($old['image'])): ?>
                        <!-- O ficheiro não existe neste servidor (ex.: carregado noutra máquina) -->
                        <div class="img-placeholder form-preview" role="img" aria-label="Imagem atual indisponível"><span>Imagem indisponível</span></div>
                    <?php endif; ?>
                    <img src="" alt="Pré-visualização da imagem escolhida" class="form-preview" id="image-preview" hidden>
                <?php endif; ?>

                <input type="file" id="image" name="image" class="form-input"
                       accept="image/jpeg,image/png,image/webp"
                       <?= isset($errors['image']) ? 'aria-invalid="true" aria-describedby="image-erro"' : 'aria-describedby="image-ajuda"' ?>>

                <?php if (isset($errors['image'])): ?>
                    <p class="form-error" id="image-erro"><?= e($errors['image']) ?></p>
                <?php else: ?>
                    <p class="form-hint" id="image-ajuda">
                        JPG, PNG ou WebP, até 2 MB.
                        <?= !empty($old['image']) ? 'Escolhe um ficheiro só se quiseres substituir a atual.' : '' ?>
                    </p>
                <?php endif; ?>
            </div>

                        <script>
                // Mostra no formulário a imagem escolhida, antes de submeter.
                (function () {
                    var campo = document.getElementById('image');
                    var previa = document.getElementById('image-preview');
                    if (!campo || !previa) return;
                    var atual = previa.getAttribute('data-atual') || '';
                    campo.addEventListener('change', function () {
                        var f = campo.files && campo.files[0];
                        if (f && f.type.indexOf('image/') === 0) {
                            previa.src = URL.createObjectURL(f);
                            previa.hidden = false;
                        } else if (atual) {
                            previa.src = atual;
                        } else {
                            previa.removeAttribute('src');
                            previa.hidden = true;
                        }
                    });
                })();
            </script>

            <ol class="compose__steps" aria-label="Percurso da notícia">
                <li class="is-current">Submissão</li>
                <li>Revisão pelo administrador</li>
                <li>Publicação no site</li>
            </ol>

            <div class="form-actions form-actions--stack">
                <button type="submit" class="btn btn--block"><?= $isEdit ? 'Guardar e submeter' : 'Submeter para aprovação' ?></button>
                <a href="<?= url('jornalista/noticias') ?>" class="btn btn--ghost btn--block">Cancelar</a>
            </div>

        </section>
    </aside>

</form>

<?php require __DIR__ . '/../../layouts/panel-footer.php'; ?>
