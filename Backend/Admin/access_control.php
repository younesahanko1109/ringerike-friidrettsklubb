<?php
// Shared access checks for administrator pages and form handlers.
function require_admin_access(bool $requirePost = false): void
{
    if (session_status() !== PHP_SESSION_ACTIVE && !session_start()) {
        http_response_code(500);
        exit('Session unavailable.');
    }

    $adminId = $_SESSION['admin_id'] ?? null;
    if ((!is_int($adminId) && !is_string($adminId)) ||
        !preg_match('/^[1-9][0-9]*$/D', (string) $adminId) ||
        filter_var($adminId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) === false ||
        isset($_SESSION['trener_id']) || isset($_SESSION['medlem_id'])) {
        http_response_code(403);
        exit('Access denied.');
    }

    if ($requirePost) {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            header('Allow: POST');
            http_response_code(405);
            exit('Method not allowed.');
        }
        $expected = $_SESSION['admin_csrf_token'] ?? null;
        $provided = $_POST['csrf_token'] ?? null;
        if (!is_string($expected) || $expected === '' ||
            !is_string($provided) || !hash_equals($expected, $provided)) {
            http_response_code(403);
            exit('Invalid request.');
        }
    }
}

function admin_csrf_field(): string
{
    if (!isset($_SESSION['admin_csrf_token']) ||
        !is_string($_SESSION['admin_csrf_token'])) {
        $_SESSION['admin_csrf_token'] = bin2hex(random_bytes(32));
    }
    return '<input type="hidden" name="csrf_token" value="' .
        htmlspecialchars($_SESSION['admin_csrf_token'], ENT_QUOTES, 'UTF-8') . '">';
}
