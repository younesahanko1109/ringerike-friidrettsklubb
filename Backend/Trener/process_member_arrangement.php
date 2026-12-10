<?php
require_once __DIR__ . '/access_control.php';
$coachId = require_coach_post();
require_once __DIR__ . '/write_support.php';
require __DIR__ . '/../supabase_connect.php';

try {
    $action = coach_action(['add', 'update', 'delete']);
    $id = $action === 'add' ? null : coach_id('id');
    $oldScope = 'EXISTS (SELECT 1 FROM arrangement a WHERE a.arrangement_id = medlem_arrangement.arrangement_id AND a.trener_id = :old_coach) AND EXISTS (SELECT 1 FROM medlemmer m JOIN trener_gruppe tg ON tg.gruppe_id = m.gruppe_id WHERE m.medlem_id = medlem_arrangement.medlem_id AND tg.trener_id = :old_group_coach)';
    if ($action === 'delete') {
        coach_execute($pdo, 'DELETE FROM medlem_arrangement WHERE id = :id AND ' . $oldScope,
            [':id' => $id, ':old_coach' => $coachId, ':old_group_coach' => $coachId]);
    } else {
        $params = [':member' => coach_id('medlem_id'), ':event' => coach_id('arrangement_id'),
            ':new_coach' => $coachId, ':new_group_coach' => $coachId];
        $newScope = 'a.trener_id = :new_coach AND EXISTS (SELECT 1 FROM trener_gruppe tg WHERE tg.gruppe_id = m.gruppe_id AND tg.trener_id = :new_group_coach)';
        if ($action === 'add') {
            coach_execute($pdo, 'INSERT INTO medlem_arrangement (medlem_id, arrangement_id)
                SELECT m.medlem_id, a.arrangement_id FROM medlemmer m CROSS JOIN arrangement a
                WHERE m.medlem_id = :member AND a.arrangement_id = :event AND ' . $newScope, $params);
        } else {
            $params += [':id' => $id, ':old_coach' => $coachId, ':old_group_coach' => $coachId];
            coach_execute($pdo, 'UPDATE medlem_arrangement SET medlem_id = m.medlem_id, arrangement_id = a.arrangement_id
                FROM medlemmer m CROSS JOIN arrangement a WHERE medlem_arrangement.id = :id
                AND m.medlem_id = :member AND a.arrangement_id = :event AND ' . $newScope . ' AND ' . $oldScope, $params);
        }
    }
    coach_finish('manage_member_arrangement.php', true);
} catch (Throwable $e) {
    error_log('Coach write operation failed.');
    coach_finish('manage_member_arrangement.php', false);
}
