<?php
/**
 * Receives mouse/keyboard activity signals and adds up work and rest time.
 * No keys or mouse positions are stored.
 */
// Receives "mouse or keyboard was used" signals. No keys or positions are sent or stored.
const BASE = '../';
require __DIR__ . '/../../includes/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }
check_csrf();
$u = me();
if (!$u || $u['role'] !== 'employee') { http_response_code(401); exit; }
$now = time(); $day = date('Y-m-d');
$db->beginTransaction();
q('INSERT IGNORE INTO time_log(user_id,day) VALUES(?,?)', [$u['id'], $day]);
$last = q('SELECT last FROM time_log WHERE user_id=? AND day=? FOR UPDATE', [$u['id'], $day])->fetchColumn();
// Time since the previous signal is either work or rest
if ($last !== null) {
    $gap = max(0, $now - (int)$last);
    $col = $gap >= IDLE ? 'rest' : 'active';
    q("UPDATE time_log SET $col=$col+? WHERE user_id=? AND day=?", [$gap, $u['id'], $day]);
}
q('UPDATE time_log SET last=? WHERE user_id=? AND day=?', [$now, $u['id'], $day]);
$db->commit();
http_response_code(204);
