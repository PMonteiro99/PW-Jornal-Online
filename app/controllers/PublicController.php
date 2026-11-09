<?php

require_once __DIR__ . '/../models/ArticleManager.php';
require_once __DIR__ . '/../models/CategoryManager.php';
require_once __DIR__ . '/../models/UserManager.php';

/**
 * Base dos controllers do site público (só leitura).
 *
 * Acrescenta aos dados de cada página a lista de categorias (usada no menu)
 * e o aviso de erro quando a base de dados não responde.
 */
abstract class PublicController extends Controller
{
    // Indica que algum dado não pôde ser carregado (ex.: base de dados indisponível)
    protected bool $loadError = false;

    /**
     * Executa uma consulta aos Models. Se falhar, regista o erro e devolve $default.
     */
    protected function load(callable $consulta, mixed $default = []): mixed
    {
        try {
            return $consulta();
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $this->loadError = true;

            return $default;
        }
    }

    /**
     * Mostra uma view pública, enviando-lhe também as categorias e o estado de erro.
     */
    protected function render(string $view, array $data = []): void
    {
        $categories = $this->load(fn() => (new CategoryManager())->getAllCategories());

        $this->view($view, array_merge($data, [
            'categories' => $categories,
            'loadError' => $this->loadError
        ]));
    }
}