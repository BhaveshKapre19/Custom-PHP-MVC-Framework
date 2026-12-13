<?php

declare(strict_types=1);

function startSecureSession(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    if (PHP_SAPI !== 'cli' && !headers_sent()) {
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');
    }

    session_start();
}

function flash(string $name = '', string $message = '', string $class = 'alert alert-success'): void
{
    if ($name === '') {
        return;
    }

    if ($message !== '') {
        $_SESSION[$name] = $message;
        $_SESSION[$name . '_class'] = $class;
        return;
    }

    if (!empty($_SESSION[$name])) {
        $alertClass = htmlspecialchars((string) ($_SESSION[$name . '_class'] ?? 'alert alert-info'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $alertMsg = htmlspecialchars((string) $_SESSION[$name], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        echo '<div class="' . $alertClass . '" id="msg-flash" role="alert">' . $alertMsg . '</div>';
        unset($_SESSION[$name], $_SESSION[$name . '_class']);
    }
}

function isLoggedIn(): bool
{
    return !empty($_SESSION['user_id']);
}

function isActive(): bool
{
    return (int) ($_SESSION['user_status'] ?? 0) === 1;
}

function loginUser(object $user): void
{
    if (session_status() === PHP_SESSION_ACTIVE && PHP_SAPI !== 'cli' && !headers_sent()) {
        session_regenerate_id(true);
    }

    $_SESSION['user_id'] = (int) $user->user_id;
    $_SESSION['user_name'] = (string) $user->user_name;
    $_SESSION['user_email'] = (string) $user->user_email;
    $_SESSION['user_role'] = strtolower((string) $user->user_role);
    $_SESSION['user_image'] = (string) ($user->user_image ?? 'default-avatar.png');
    $_SESSION['user_status'] = (int) $user->status;
}

function logoutUser(): void
{
    $_SESSION = [];

    if (PHP_SAPI !== 'cli' && ini_get('session.use_cookies') && !headers_sent()) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    if (session_status() === PHP_SESSION_ACTIVE) {
        session_destroy();
    }
}
