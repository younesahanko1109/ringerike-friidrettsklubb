<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require __DIR__ . '/../Backend/Trener/write_support.php';

$cases = [
    ['valid ID', ['id' => '7'], fn() => coach_id('id'), 7],
    ['missing optional ID', [], fn() => coach_id('id', false), null],
    ['zero ID', ['id' => '0'], fn() => coach_id('id'), 'reject'],
    ['array ID', ['id' => ['7']], fn() => coach_id('id'), 'reject'],
    ['negative ID', ['id' => '-1'], fn() => coach_id('id'), 'reject'],
    ['invalid ID', ['id' => '7x'], fn() => coach_id('id'), 'reject'],
    ['overflow ID', ['id' => '99999999999999999999'], fn() => coach_id('id'), 'reject'],
    ['required empty text', ['sted' => '  '], fn() => coach_input('sted', true), 'reject'],
    ['oversized text', ['sted' => 'abcd'], fn() => coach_input('sted', true, 3), 'reject'],
    ['valid date', ['dato' => '2024-02-29'], fn() => coach_date(), '2024-02-29'],
    ['invalid date', ['dato' => '2025-02-29'], fn() => coach_date(), 'reject'],
    ['allowed action', ['action' => 'update'], fn() => coach_action(['update']), 'update'],
    ['restricted action', ['action' => 'delete'], fn() => coach_action(['update']), 'reject'],
];
$failed = 0;
foreach ($cases as [$label, $post, $run, $expected]) {
    $_POST = $post;
    try { $result = $run(); } catch (InvalidArgumentException $e) { $result = 'reject'; }
    $pass = $result === $expected;
    echo ($pass ? 'PASS ' : 'FAIL ') . $label . PHP_EOL;
    $failed += $pass ? 0 : 1;
}
echo (count($cases) - $failed) . '/' . count($cases) . ' passed' . PHP_EOL;
exit($failed ? 1 : 0);
