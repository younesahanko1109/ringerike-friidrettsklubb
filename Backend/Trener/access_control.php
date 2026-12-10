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
