<?php
require_once __DIR__ . '/access_control.php';
$coachId = require_coach_post();
require_once __DIR__ . '/write_support.php';
require __DIR__ . '/../supabase_connect.php';

try {
    $action = coach_action(['add', 'update', 'delete']);
    $id = $action === 'add' ? null : coach_id('resultat_f_id');
    if ($action === 'delete') {
        coach_execute($pdo, 'DELETE FROM friidrettresultater WHERE resultat_f_id = :id AND EXISTS (SELECT 1 FROM medlemmer m JOIN trener_gruppe tg ON tg.gruppe_id = m.gruppe_id WHERE m.medlem_id = friidrettresultater.medlem_id AND tg.trener_id = :coach)', [':id' => $id, ':coach' => $coachId]);
    } else {
        $params = [':coach' => $coachId, ':dato' => coach_date(),
            ':sted' => coach_input('sted', true),
            ':ovelse' => coach_input('ovelse', true),
            ':distanse' => coach_id('distanse', false),
            ':startnummer' => coach_id('startnummer', false),
            ':resultat' => coach_input('resultat', false),
            ':plassering' => coach_id('plassering', false)];
        if ($action === 'add') {
            $params[':member'] = coach_id('medlem_id');
            coach_execute($pdo, "INSERT INTO friidrettresultater (medlem_id, medlemskapstype, navn, dato, sted, ovelse, distanse, startnummer, resultat, plassering)
                SELECT m.medlem_id, m.medlemskapstype, m.navn, :dato, :sted, :ovelse, :distanse, :startnummer, :resultat, :plassering FROM medlemmer m
                WHERE m.medlem_id = :member AND m.medlemskapstype IN ('Friidrett', 'Kombinasjon')
                AND EXISTS (SELECT 1 FROM trener_gruppe tg WHERE tg.gruppe_id = m.gruppe_id AND tg.trener_id = :coach)", $params);
        } else {
            // Preserve the original member identity and check ownership in the write itself.
            $params[':id'] = $id;
            coach_execute($pdo, 'UPDATE friidrettresultater SET dato = :dato, sted = :sted, ovelse = :ovelse, distanse = :distanse, startnummer = :startnummer, resultat = :resultat, plassering = :plassering WHERE resultat_f_id = :id AND EXISTS (SELECT 1 FROM medlemmer m JOIN trener_gruppe tg ON tg.gruppe_id = m.gruppe_id WHERE m.medlem_id = friidrettresultater.medlem_id AND tg.trener_id = :coach)', $params);
        }
    }
    coach_finish('manage_friidrett_result.php', true);
} catch (Throwable $e) {
    error_log('Coach write operation failed.');
    coach_finish('manage_friidrett_result.php', false);
}
