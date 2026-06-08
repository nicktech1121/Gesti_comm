<?php
namespace App\Core;

/**
 * Contrôleur de base – toutes les méthodes partagées entre contrôleurs.
 */
abstract class Controller
{
    protected Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    // -----------------------------------------------------------------------
    // Rendu de vues
    // -----------------------------------------------------------------------

    /**
     * Charge et affiche une vue avec ses données.
     *
     * @param string $view   Chemin relatif dans app/Views/ (ex: 'approvisionnement/bc/index')
     * @param array  $data   Variables à injecter dans la vue
     * @param string $layout Fichier de layout à utiliser
     */
    protected function render(string $view, array $data = [], string $layout = 'main'): void
    {
        // Extraction des données → variables locales dans la vue
        extract($data);

        // Capture du contenu de la vue
        ob_start();
        $viewFile = ROOT_PATH . '/app/Views/' . $view . '.php';
        if (!file_exists($viewFile)) {
            ob_end_clean();
            throw new \RuntimeException("Vue introuvable : $viewFile");
        }
        require $viewFile;
        $content = ob_get_clean();

        // Injection dans le layout
        $layoutFile = ROOT_PATH . '/app/Views/layouts/' . $layout . '.php';
        if (file_exists($layoutFile)) {
            require $layoutFile;
        } else {
            echo $content;
        }
    }

    /**
     * Réponse JSON (pour les appels AJAX).
     */
    protected function json(mixed $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }

    /**
     * Redirige vers une URL.
     */
    protected function redirect(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }

    // -----------------------------------------------------------------------
    // Session & Authentification
    // -----------------------------------------------------------------------

    /**
     * Vérifie que l'utilisateur est connecté.
     * Redirige vers login sinon.
     */
    public function checkAuth(): bool
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return isset($_SESSION['user_id']);
    }

    protected function currentUser(): ?array
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return $_SESSION['user'] ?? null;
    }

    protected function currentUserId(): int
    {
        return (int)($_SESSION['user_id'] ?? 0);
    }

    /**
     * Vérifie qu'un droit spécifique est accordé à l'utilisateur courant.
     */
    protected function hasDroit(string $code): bool
    {
        $droits = $_SESSION['droits'] ?? [];
        return in_array($code, $droits, true);
    }

    protected function requireDroit(string $code): void
    {
        if (!$this->hasDroit($code)) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Accès refusé – droit insuffisant.'];
            $this->redirect(BASE_URL . '/index.php?controller=dashboard&action=index');
        }
    }

    // -----------------------------------------------------------------------
    // Flash messages
    // -----------------------------------------------------------------------

    protected function flash(string $type, string $message): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    // -----------------------------------------------------------------------
    // Helpers
    // -----------------------------------------------------------------------

    protected function post(string $key, mixed $default = null): mixed
    {
        return $_POST[$key] ?? $default;
    }

    protected function get(string $key, mixed $default = null): mixed
    {
        return $_GET[$key] ?? $default;
    }

    protected function isPost(): bool
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }
}
