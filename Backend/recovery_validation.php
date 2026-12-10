<?php
// Pure validation helpers for the password recovery form.
function recovery_token_valid($token): bool
{
    return is_string($token) && strlen($token) <= 8192 &&
        preg_match('/^[A-Za-z0-9_-]+\.[A-Za-z0-9_-]+\.[A-Za-z0-9_-]+$/D', $token) === 1;
}

function recovery_password_valid($password, $confirm): bool
{
    // Match the original UI policy, and prevent silent bcrypt truncation.
    return is_string($password) && is_string($confirm) &&
        $password === $confirm && strlen($password) >= 8 && strlen($password) <= 72 &&
        !str_contains($password, "\0") &&
        preg_match('/[a-z]/', $password) === 1 &&
        preg_match('/[A-Z]/', $password) === 1 &&
        preg_match('/[0-9]/', $password) === 1 &&
        preg_match('/[\W_]/', $password) === 1;
}

function recovery_identity_valid($identity): bool
{
    return is_array($identity) && is_string($identity['id'] ?? null) &&
        preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/Di', $identity['id']) === 1 &&
        is_string($identity['email'] ?? null) &&
        filter_var($identity['email'], FILTER_VALIDATE_EMAIL) !== false &&
        !empty($identity['email_confirmed_at']);
}
