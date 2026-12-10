<?php
// Require a coach session before reading coach-area data.
function require_coach_access(): int
{
    if (session_status() !== PHP_SESSION_ACTIVE && !session_start()) {
        http_response_code(500);
        exit('Session unavailable.');
    }
    $id = $_SESSION['trener_id'] ?? null;
    if ((!is_int($id) && !is_string($id)) ||
        !preg_match('/^[1-9][0-9]*$/D', (string) $id) ||
        filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) === false ||
        isset($_SESSION['admin_id']) || isset($_SESSION['medlem_id'])) {
        http_response_code(403);
        exit('Access denied.');
    }
    return (int) $id;
}

function require_coach_post(): int
{
    $id = require_coach_access();
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        header('Allow: POST');
        http_response_code(405);
        exit('Method not allowed.');
    }
    $expected = $_SESSION['coach_csrf_token'] ?? null;
    $provided = $_POST['csrf_token'] ?? null;
    if (!is_string($expected) || $expected === '' ||
        !is_string($provided) || !hash_equals($expected, $provided)) {
        http_response_code(403);
        exit('Invalid request.');
    }
    return $id;
}

function coach_csrf_field(): string
{
    if (!isset($_SESSION['coach_csrf_token']) ||
        !is_string($_SESSION['coach_csrf_token']) ||
        $_SESSION['coach_csrf_token'] === '') {
        $_SESSION['coach_csrf_token'] = bin2hex(random_bytes(32));
    }
    return '<input type="hidden" name="csrf_token" value="' .
        htmlspecialchars($_SESSION['coach_csrf_token'], ENT_QUOTES, 'UTF-8') . '">';
}
