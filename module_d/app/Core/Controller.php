<?php
namespace Core;

abstract class Controller
{
    protected Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    protected function requireDroit(string $code): void
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /module_d/public/login');
            exit;
        }
        if (isset($_SESSION['droits']) && in_array('ALL', $_SESSION['droits'])) return;
        if (!isset($_SESSION['droits']) || !in_array($code, $_SESSION['droits'])) {
            http_response_code(403);
            die('<h2 style="font-family:sans-serif">403 — Accès refusé<br><small>Droit requis : '
                . htmlspecialchars($code) . '</small></h2>');
        }
    }

    protected function requireAuth(): void
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /module_d/public/login');
            exit;
        }
    }

    protected function render(string $view, array $data = []): void
    {
        extract($data);
        $viewsDir    = ROOT_DIR . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'Views' . DIRECTORY_SEPARATOR;
        $contentView = $viewsDir . str_replace('/', DIRECTORY_SEPARATOR, $view) . '.php';
        $layoutFile  = $viewsDir . 'layouts' . DIRECTORY_SEPARATOR . 'main.php';

        if (!file_exists($contentView)) {
            die('Vue introuvable : ' . htmlspecialchars($contentView));
        }
        require $layoutFile;
    }

    protected function renderLogin(string $view, array $data = []): void
    {
        extract($data);
        $file = ROOT_DIR . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'Views'
              . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $view) . '.php';
        require $file;
    }

    protected function e(mixed $value): string
    {
        return htmlspecialchars((string)$value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    protected function json(array $data, int $code = 200): void
    {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    protected function redirect(string $path): void
    {
        header('Location: /module_d/public' . $path);
        exit;
    }

    protected function flash(string $type, string $message): void
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }
}
