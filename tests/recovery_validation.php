<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require __DIR__ . '/../Backend/recovery_validation.php';
$identity = ['id' => '00000000-0000-0000-0000-000000000001', 'email' => 'test@example.invalid', 'email_confirmed_at' => '2025-01-01'];
$cases = [
    'token format' => recovery_token_valid('abc.def.ghi'),
    'missing token' => !recovery_token_valid(null),
    'array token' => !recovery_token_valid(['abc.def.ghi']),
    'invalid token characters' => !recovery_token_valid("abc.def.ghi\r\n"),
    'oversized token' => !recovery_token_valid(str_repeat('a', 8192) . '.b.c'),
    'valid password' => recovery_password_valid('Test123!', 'Test123!'),
    'mismatch' => !recovery_password_valid('Test123!', 'Test123?'),
    'short password' => !recovery_password_valid('Ab1!', 'Ab1!'),
    'array password' => !recovery_password_valid(['Test123!'], 'Test123!'),
    'missing complexity' => !recovery_password_valid('test1234', 'test1234'),
    'too long' => !recovery_password_valid(str_repeat('A', 73) . 'a1!', str_repeat('A', 73) . 'a1!'),
    'valid identity shape' => recovery_identity_valid($identity),
    'missing auth ID' => !recovery_identity_valid(['email' => 'test@example.invalid']),
    'unconfirmed email' => !recovery_identity_valid(array_replace($identity, ['email_confirmed_at' => null])),
    'invalid email' => !recovery_identity_valid(array_replace($identity, ['email' => 'invalid'])),
];
$failed = 0;
foreach ($cases as $name => $pass) {
    echo ($pass ? 'PASS ' : 'FAIL ') . $name . PHP_EOL;
    $failed += $pass ? 0 : 1;
}
echo (count($cases) - $failed) . '/' . count($cases) . ' passed' . PHP_EOL;
exit($failed ? 1 : 0);
