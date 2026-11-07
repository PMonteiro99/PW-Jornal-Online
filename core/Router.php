<?php

class Router
{
    private array $routes = [];

    /**
     * Regista uma rota GET.
     */
    public function get(string $path, $callback): void
    {
        $this->addRoute('GET', $path, $callback);
    }

    /**
     * Regista uma rota POST.
     */
    public function post(string $path, $callback): void
    {
        $this->addRoute('POST', $path, $callback);
    }

    /**
     * Guarda uma rota.
     */
    private function addRoute(
        string $method,
        string $path,
        $callback
    ): void {
        $this->routes[] = [
            'method' => $method,
            'path' => $path,
            'callback' => $callback
        ];
    }

    /**
     * Procura e executa a rota correspondente.
     */
    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'];

        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        $path = rtrim($path, '/');

        if ($path === '') {
            $path = '/';
        }

        foreach ($this->routes as $route) {
            if (
                $route['method'] === $method &&
                $route['path'] === $path
            ) {
                $callback = $route['callback'];

                if (is_array($callback)) {
                    $controller = new $callback[0]();

                    call_user_func_array(
                        [$controller, $callback[1]],
                        []
                    );
                } else {
                    call_user_func($callback);
                }

                return;
            }
        }

        http_response_code(404);
        echo 'Página não encontrada.';
    }
}