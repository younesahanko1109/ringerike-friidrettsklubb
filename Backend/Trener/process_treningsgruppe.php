<?php
require_once __DIR__ . '/access_control.php';
$coachId = require_coach_post();
require_once __DIR__ . '/write_support.php';
require __DIR__ . '/../supabase_connect.php';

try {
    // Coaches may edit assigned groups; deletion and assignment changes remain admin-only.
    $action = coach_action(['update']);
    coach_execute($pdo,
        'UPDATE treningsgrupper SET kull = :kull, treningsdager = :dager, beskrivelse = :beskrivelse
         WHERE gruppe_id = :id AND EXISTS (SELECT 1 FROM trener_gruppe tg WHERE tg.gruppe_id = treningsgrupper.gruppe_id AND tg.trener_id = :coach)',
        [':kull' => coach_input('kull', true), ':dager' => coach_input('treningsdager'), ':beskrivelse' => coach_input('beskrivelse'), ':id' => coach_id('gruppe_id'), ':coach' => $coachId]);
    coach_finish('manage_treningsgrupper.php', true);
} catch (Throwable $e) {
    error_log('Coach write operation failed.');
    coach_finish('manage_treningsgrupper.php', false);
}
