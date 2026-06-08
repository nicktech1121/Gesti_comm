<?php

namespace Core;

/**
 * Router — Dispatch les requêtes vers les contrôleurs
 * Module D - Gestion des Utilisateurs
 */
class Router
{
    private array $routes = [];

    public function get(string $path, string $controller, string $action): void
    {
        $this->routes['GET'][$path] = ['controller' => $controller, 'action' => $action];
    }

    public function post(string $path, string $controller, string $action): void
    {
        $this->routes['POST'][$path] = ['controller' => $controller, 'action' => $action];
    }

    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        // Supprimer le préfixe du module si présent
        $uri = preg_replace('#^/module_d/public#', '', $uri);
        $uri = $uri ?: '/';

        // Correspondance exacte d'abord
        if (isset($this->routes[$method][$uri])) {
            $this->call($this->routes[$method][$uri]);
            return;
        }

        // Correspondance avec paramètres dynamiques (:id)
        foreach ($this->routes[$method] ?? [] as $pattern => $target) {
            $regex = '#^' . preg_replace('#:([a-zA-Z_]+)#', '(?P<$1>[^/]+)', $pattern) . '$#';
            if (preg_match($regex, $uri, $matches)) {
                // Injecter les paramètres dans $_GET
                foreach ($matches as $k => $v) {
                    if (!is_int($k)) {
                        $_GET[$k] = $v;
                    }
                }
                $this->call($target);
                return;
            }
        }

        // 404
        http_response_code(404);
        echo '<h1>404 — Route introuvable</h1><p>' . htmlspecialchars($uri) . '</p>';
    }

    private function call(array $target): void
    {
        $controllerClass = 'Controllers\\' . $target['controller'];
        $action          = $target['action'];

        if (!class_exists($controllerClass)) {
            die("Contrôleur introuvable : $controllerClass");
        }

        $controller = new $controllerClass();
        if (!method_exists($controller, $action)) {
            die("Action introuvable : $action dans $controllerClass");
        }

        $controller->$action();
    }
}
