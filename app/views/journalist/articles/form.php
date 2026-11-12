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

<section class="panel-card form-card">

    <?php if (($status ?? null) === Article::STATUS_REJECTED): ?>
        <div class="alert alert--warning" role="status">
            Esta notícia foi rejeitada por um administrador. Revê o conteúdo e guarda para a voltares a submeter.
        </div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <div class="alert alert--error" role="alert"><?= e($error) ?></div>
    <?php elseif (!empty($errors)): ?>
        <div class="alert alert--error" role="alert">Corrige os campos assinalados e tenta novamente.</div>
    <?php endif; ?>

    <form action="<?= url($action) ?>" method="POST" class="form" novalidate>

        <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">

        <?php if ($isEdit): ?>
            <input type="hidden" name="id" value="<?= (int) $articleId ?>">
        <?php endif; ?>

        <div class="form-group">
            <label for="title" class="form-label">Título</label>
            <input type="text" id="title" name="title"
                   class="form-input<?= isset($errors['title']) ? ' is-invalid' : '' ?>"
                   <?= isset($errors['title']) ? 'aria-invalid="true" aria-describedby="title-erro"' : '' ?>
                   value="<?= e($old['title'] ?? '') ?>"
                   maxlength="255" required>
            <?php if (isset($errors['title'])): ?>
                <p class="form-error" id="title-erro"><?= e($errors['title']) ?></p>
            <?php endif; ?>
        </div>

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
            <label for="summary" class="form-label">Resumo <span class="muted">(opcional)</span></label>
            <textarea id="summary" name="summary" rows="3"
                      class="form-input<?= isset($errors['summary']) ? ' is-invalid' : '' ?>"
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
                      class="form-input<?= isset($errors['content']) ? ' is-invalid' : '' ?>"
                      <?= isset($errors['content']) ? 'aria-invalid="true" aria-describedby="content-erro"' : 'aria-describedby="content-ajuda"' ?>
                      required><?= e($old['content'] ?? '') ?></textarea>
            <?php if (isset($errors['content'])): ?>
                <p class="form-error" id="content-erro"><?= e($errors['content']) ?></p>
            <?php else: ?>
                <p class="form-hint" id="content-ajuda">Separa os parágrafos com uma linha em branco.</p>
            <?php endif; ?>
        </div>

        <div class="form-actions">
            <a href="<?= url('jornalista/noticias') ?>" class="btn btn--ghost">Cancelar</a>
            <button type="submit" class="btn"><?= $isEdit ? 'Guardar e submeter' : 'Submeter para aprovação' ?></button>
        </div>

    </form>

</section>

<?php require __DIR__ . '/../../layouts/panel-footer.php'; ?>
