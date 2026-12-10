<?php
require_once __DIR__ . '/access_control.php';
$coachId = require_coach_post();
require_once __DIR__ . '/write_support.php';
require __DIR__ . '/../supabase_connect.php';

try {
    $action = coach_action(['add', 'update', 'delete']);
    $id = $action === 'add' ? null : coach_id('arrangement_id');
    if ($action === 'delete') {
        coach_execute($pdo, 'DELETE FROM arrangement WHERE arrangement_id = :id AND trener_id = :coach', [':id' => $id, ':coach' => $coachId]);
    } else {
        // The session, not the submitted trainer field, determines the owner.
        $time = coach_input('tid', false, 8);
        if ($time !== null && !preg_match('/^(?:[01][0-9]|2[0-3]):[0-5][0-9](?::[0-5][0-9])?$/D', $time)) throw new InvalidArgumentException('Ugyldig tid.');
        $params = [':coach' => $coachId, ':dato' => coach_date(), ':tid' => $time,
            ':sted' => coach_input('sted', true), ':type' => coach_input('type'), ':beskrivelse' => coach_input('beskrivelse')];
        if ($action === 'add') {
            coach_execute($pdo, 'INSERT INTO arrangement (trener_id, dato, tid, sted, type, beskrivelse) VALUES (:coach, :dato, :tid, :sted, :type, :beskrivelse)', $params);
        } else {
            $params[':id'] = $id;
            coach_execute($pdo, 'UPDATE arrangement SET dato = :dato, tid = :tid, sted = :sted, type = :type, beskrivelse = :beskrivelse WHERE arrangement_id = :id AND trener_id = :coach', $params);
        }
    }
    coach_finish('manage_arrangement.php', true);
} catch (Throwable $e) {
    error_log('Coach write operation failed.');
    coach_finish('manage_arrangement.php', false);
}
