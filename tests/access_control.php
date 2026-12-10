<?php
// CLI-only regression tests: no network, database or production credentials.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
$cases = [
    'coach-guest' => [[], 'GET', null, 403],
    'coach-admin' => [['admin_id' => 1], 'GET', null, 403],
    'coach-member' => [['medlem_id' => 1], 'GET', null, 403],
    'coach-invalid' => [['trener_id' => '0'], 'GET', null, 403],
    'coach-array' => [['trener_id' => [1]], 'GET', null, 403],
    'coach-mixed' => [['trener_id' => 7, 'admin_id' => 1], 'GET', null, 403],
    'coach-valid' => [['trener_id' => '7'], 'GET', null, 200],
    'coach-write-get' => [['trener_id' => 7], 'GET', null, 405],
    'coach-write-missing' => [['trener_id' => 7, 'coach_csrf_token' => 'test-token'], 'POST', null, 403],
    'coach-write-wrong' => [['trener_id' => 7, 'coach_csrf_token' => 'test-token'], 'POST', 'wrong', 403],
    'coach-write-array' => [['trener_id' => 7, 'coach_csrf_token' => 'test-token'], 'POST', ['test-token'], 403],
    'coach-write-valid' => [['trener_id' => 7, 'coach_csrf_token' => 'test-token'], 'POST', 'test-token', 200],
    'coach-write-admin' => [['admin_id' => 1, 'coach_csrf_token' => 'test-token'], 'POST', 'test-token', 403],
    'coach-field' => [['trener_id' => 7], 'GET', null, 200],
    'admin-mixed' => [['admin_id' => 1, 'trener_id' => 7], 'GET', null, 403],
    'admin-guest' => [[], 'GET', null, 403],
    'admin-coach' => [['trener_id' => 7], 'GET', null, 403],
    'admin-member' => [['medlem_id' => 7], 'GET', null, 403],
    'admin-valid' => [['admin_id' => 1], 'GET', null, 200],
    'admin-write-get' => [['admin_id' => 1], 'GET', null, 405],
    'admin-write-missing' => [['admin_id' => 1, 'admin_csrf_token' => 'test-token'], 'POST', null, 403],
    'admin-write-wrong' => [['admin_id' => 1, 'admin_csrf_token' => 'test-token'], 'POST', 'wrong', 403],
    'admin-write-array' => [['admin_id' => 1, 'admin_csrf_token' => 'test-token'], 'POST', ['test-token'], 403],
    'admin-write-valid' => [['admin_id' => 1, 'admin_csrf_token' => 'test-token'], 'POST', 'test-token', 200],
    'admin-field' => [['admin_id' => 1], 'GET', null, 200],
];
if (isset($argv[1])) {
    $name = $argv[1];
    if (!isset($cases[$name])) exit(2);
    [$session, $method, $token] = $cases[$name];
    session_start();
    $_SESSION = $session;
    $_SERVER['REQUEST_METHOD'] = $method;
    $_POST = $token === null ? [] : ['csrf_token' => $token];
    register_shutdown_function(static function (): void {
        echo "\nSTATUS=" . (http_response_code() ?: 200) . "\n";
    });
    if (str_starts_with($name, 'coach-')) {
        require __DIR__ . '/../Backend/Trener/access_control.php';
        $id = str_starts_with($name, 'coach-write-') ? require_coach_post() : require_coach_access();
        if ($id !== 7) exit(3);
        if ($name === 'coach-field') {
            $field = coach_csrf_field();
            $token = $_SESSION['coach_csrf_token'] ?? '';
            if (!preg_match('/^[a-f0-9]{64}$/D', $token) || !str_contains($field, $token) || coach_csrf_field() !== $field) exit(3);
        }
    } else {
        require __DIR__ . '/../Backend/Admin/access_control.php';
        require_admin_access(str_starts_with($name, 'admin-write-'));
        if ($name === 'admin-field') {
            $field = admin_csrf_field();
            $token = $_SESSION['admin_csrf_token'] ?? '';
            if (!preg_match('/^[a-f0-9]{64}$/D', $token) || !str_contains($field, $token) || admin_csrf_field() !== $field) exit(3);
        }
    }
    echo 'ALLOWED';
    exit;
}
$failed = 0;
foreach ($cases as $name => $case) {
    $output = [];
    $command = escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg(__FILE__) . ' ' . escapeshellarg($name);
    exec($command, $output, $code);
    $body = implode("\n", $output);
    $expected = $case[3];
    $pass = $code === 0 && str_contains($body, 'STATUS=' . $expected) &&
        (str_contains($body, 'ALLOWED') === ($expected === 200));
    echo ($pass ? 'PASS ' : 'FAIL ') . $name . PHP_EOL;
    $failed += $pass ? 0 : 1;
}
echo (count($cases) - $failed) . '/' . count($cases) . ' passed' . PHP_EOL;
exit($failed ? 1 : 0);
