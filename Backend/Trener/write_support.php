<?php
// Shared input validation for coach-only write handlers.
function coach_input(string $key, bool $required = false, int $max = 4000): ?string
{
    $value = $_POST[$key] ?? null;
    if ($value === null || $value === '') {
        if ($required) throw new InvalidArgumentException('Mangler obligatorisk felt.');
        return null;
    }
    if (!is_string($value) || strlen($value) > $max || str_contains($value, "\0")) {
        throw new InvalidArgumentException('Ugyldig felt.');
    }
    if ($required && trim($value) === '') throw new InvalidArgumentException('Mangler obligatorisk felt.');
    return $value;
}

function coach_id(string $key, bool $required = true): ?int
{
    $value = coach_input($key, $required, 20);
    if ($value === null) return null;
    if (!preg_match('/^[1-9][0-9]*$/D', $value) ||
        filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) === false) {
        throw new InvalidArgumentException('Ugyldig ID.');
    }
    return (int) $value;
}

function coach_date(): string
{
    $value = coach_input('dato', true, 10);
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
    if (!$date || $date->format('Y-m-d') !== $value) throw new InvalidArgumentException('Ugyldig dato.');
    return $value;
}

function coach_action(array $allowed): string
{
    $action = coach_input('action', true, 20);
    if (!in_array($action, $allowed, true)) throw new InvalidArgumentException('Ugyldig handling.');
    return $action;
}

function coach_finish(string $page, bool $ok): void
{
    if (!$ok) $_SESSION['error'] = 'Operasjonen kunne ikke gjennomføres. Kontroller opplysningene og tilgangsrettighetene.';
    else $_SESSION['success'] = 'Operasjonen ble fullført.';
    header('Location: ' . $page, true, 303);
    exit;
}

function coach_execute(PDO $pdo, string $sql, array $params): void
{
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    if ($stmt->rowCount() !== 1) throw new RuntimeException('No permitted row changed.');
}
