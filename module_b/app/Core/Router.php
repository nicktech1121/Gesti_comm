<?php
namespace App\Core;

/**
 * Routeur simple basé sur l'URL query-string :
 *   index.php?controller=BonCommande&action=index
 *
 * Conventions :
 *   - controller : nom PascalCase sans le suffixe "Controller"
 *   - action     : nom camelCase de la méthode publique
 */
class Router
{
    private array $routes = [];

    /**
     * Enregistre une route.
     *
     * @param string $controller  Nom court du contrôleur (ex: 'BonCommande')
     * @param string $action      Nom de la méthode               (ex: 'index')
     * @param string $class       Nom FQCN du contrôleur
     */
    public function add(string $controller, string $action, string $class): void
    {
        $this->routes[strtolower($controller)][strtolower($action)] = $class;
    }

    /**
     * Dispatche la requête courante vers le bon contrôleur / action.
     */
    public function dispatch(): void
    {
        $controllerKey = strtolower($_GET['controller'] ?? 'dashboard');
        $actionKey     = strtolower($_GET['action']     ?? 'index');

        if (!isset($this->routes[$controllerKey][$actionKey])) {
            $this->notFound($controllerKey, $actionKey);
            return;
        }

        $class = $this->routes[$controllerKey][$actionKey];

        if (!class_exists($class)) {
            $this->notFound($controllerKey, $actionKey);
            return;
        }

        $controller = new $class();

        // Vérification du droit d'accès (via session)
        if (method_exists($controller, 'checkAuth') && !$controller->checkAuth()) {
            header('Location: ' . BASE_URL . '/index.php?controller=auth&action=login');
            exit;
        }

        $method = lcfirst(str_replace(' ', '', ucwords(str_replace('_', ' ', $actionKey))));

        if (!method_exists($controller, $method)) {
            $this->notFound($controllerKey, $actionKey);
            return;
        }

        $controller->$method();
    }

    private function notFound(string $controller, string $action): void
    {
        http_response_code(404);
        // Affichage d'une page 404 basique si la vue n'existe pas encore
        if (file_exists(ROOT_PATH . '/app/Views/errors/404.php')) {
            require ROOT_PATH . '/app/Views/errors/404.php';
        } else {
            echo "<h1>404 – Page introuvable</h1><p>Contrôleur : $controller / Action : $action</p>";
        }
    }
}
