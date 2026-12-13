<?php

declare(strict_types=1);

namespace App\Core;

use App\Helpers\Csrf;

abstract class Controller
{
    public function view(string $view, array $data = []): void
    {
        $viewPath = APPROOT . '/app/views/' . $view . '.php';
        if (!is_file($viewPath)) {
            $this->abort(404, 'View not found.');
            return;
        }

        require $viewPath;
    }

    protected function requireAuth(): void
    {
        if (!isLoggedIn()) {
            flash('auth_error', 'Please log in to continue.', 'alert alert-warning');
            redirect('users/login');
        }

        if (!isActive()) {
            logoutUser();
            flash('auth_error', 'Your account is inactive. Please contact an administrator.', 'alert alert-danger');
            redirect('users/login');
        }
    }

    protected function requireRole(string ...$roles): void
    {
        $this->requireAuth();
        $currentRole = strtolower((string) ($_SESSION['user_role'] ?? ''));
        $allowed = array_map('strtolower', $roles);
        if (!in_array($currentRole, $allowed, true)) {
            $this->abort(403, 'You do not have permission to perform this action.');
        }
    }

    protected function requirePostWithCsrf(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            $this->abort(405, 'Method Not Allowed.');
        }

        if (!Csrf::verify($_POST['_csrf'] ?? null)) {
            $this->abort(403, 'Invalid or expired security token. Please try again.');
        }
    }

    protected function abort(int $code, string $message): never
    {
        http_response_code($code);
        $errorView = APPROOT . '/app/views/errors/error.php';
        if (is_file($errorView)) {
            $data = ['code' => $code, 'message' => $message, 'title' => (string) $code];
            require $errorView;
            exit;
        }
        echo htmlspecialchars((string) $code . ' - ' . $message, ENT_QUOTES, 'UTF-8');
        exit;
    }
}
