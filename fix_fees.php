<?php
/**
 * ============================================================
 *  FEE STRUCTURE DATABASE FIX SCRIPT
 *  Access via browser: http://localhost/school/fix_fees.php
 * ============================================================
 */
$mysqli = new mysqli("localhost", "root", "", "dizaartdemo_new_school");
if ($mysqli->connect_errno) {
    die("<h2 style='color:red'>DB Connection Failed: " . $mysqli->connect_error . "</h2>");
}

$steps = [];

// ── HELPER ──────────────────────────────────────────────────
function run($mysqli, $sql, $label) {
    global $steps;
    $result = $mysqli->query($sql);
    if ($mysqli->error) {
        $steps[] = ['status' => 'error',   'label' => $label, 'msg' => $mysqli->error, 'sql' => $sql];
    } else {
        $affected = $mysqli->affected_rows;
        $steps[] = ['status' => 'ok', 'label' => $label, 'msg' => "Affected rows: $affected", 'sql' => $sql];
    }
    return $result;
}

function fetch_all($mysqli, $sql) {
    $res = $mysqli->query($sql);
    $rows = [];
    if ($res) while ($r = $res->fetch_assoc()) $rows[] = $r;
    return $rows;
}

// ════════════════════════════════════════════════════════════
//  STEP 1 – Inspect current state
// ════════════════════════════════════════════════════════════
$student_sessions = fetch_all($mysqli, "SELECT * FROM student_session");
$fee_session_groups = fetch_all($mysqli, "SELECT * FROM fee_session_groups");
$fee_groups = fetch_all($mysqli, "SELECT * FROM fee_groups");
$fee_groups_feetype = fetch_all($mysqli, "SELECT * FROM fee_groups_feetype");
$fee_masters = fetch_all($mysqli, "SELECT * FROM student_fees_master");
$feetype = fetch_all($mysqli, "SELECT * FROM feetype");

// ════════════════════════════════════════════════════════════
//  STEP 2 – Get the real student_session_id (must be > 0)
// ════════════════════════════════════════════════════════════
$real_session_row = fetch_all($mysqli, "SELECT id FROM student_session WHERE id > 0 LIMIT 1");
$real_session_id = !empty($real_session_row) ? $real_session_row[0]['id'] : null;

// If no session with id > 0, fix the session row itself
if (!$real_session_id) {
    // Check if there's a row with id=0
    $zero_session = fetch_all($mysqli, "SELECT * FROM student_session WHERE id = 0 LIMIT 1");
    if (!empty($zero_session)) {
        // Re-insert with AUTO_INCREMENT id
        $zs = $zero_session[0];
        run($mysqli,
            "INSERT INTO student_session (session_id, student_id, class_id, section_id, hostel_room_id, vehroute_id, route_pickup_point_id, transport_fees, fees_discount, is_leave, is_active, is_alumni, default_login, created_at)
             VALUES ({$zs['session_id']}, {$zs['student_id']}, {$zs['class_id']}, {$zs['section_id']}, NULL, NULL, NULL, 0.00, 0.00, 0, 'yes', 0, 1, NOW())",
            "Re-insert student_session with proper AUTO_INCREMENT id"
        );
        $real_session_id = $mysqli->insert_id;
        run($mysqli, "DELETE FROM student_session WHERE id = 0", "Remove bad student_session id=0 row");
    }
}

// ════════════════════════════════════════════════════════════
//  STEP 3 – Ensure fee_session_groups links to current session
// ════════════════════════════════════════════════════════════
$current_session = fetch_all($mysqli, "SELECT id FROM sessions WHERE is_active = 1 ORDER BY id DESC LIMIT 1");
if (empty($current_session)) {
    $current_session = fetch_all($mysqli, "SELECT id FROM sessions ORDER BY id DESC LIMIT 1");
}
$current_session_id = !empty($current_session) ? $current_session[0]['id'] : 19;

// Make sure fee_session_groups exists and has correct session_id
$fsg = fetch_all($mysqli, "SELECT * FROM fee_session_groups LIMIT 1");
if (empty($fsg)) {
    // Get fee group id
    $fg = fetch_all($mysqli, "SELECT id FROM fee_groups LIMIT 1");
    $fg_id = !empty($fg) ? $fg[0]['id'] : 1;
    run($mysqli,
        "INSERT INTO fee_session_groups (fee_groups_id, session_id, is_active, created_at)
         VALUES ($fg_id, $current_session_id, 'yes', NOW())",
        "Create fee_session_groups entry"
    );
    $fsg_id = $mysqli->insert_id;
} else {
    $fsg_id = $fsg[0]['id'];
    // Update session_id if needed
    run($mysqli,
        "UPDATE fee_session_groups SET session_id = $current_session_id WHERE id = $fsg_id",
        "Ensure fee_session_groups.session_id matches current session"
    );
}

// ════════════════════════════════════════════════════════════
//  STEP 4 – Fix fee_groups_feetype.fee_session_group_id (NULL → real id)
// ════════════════════════════════════════════════════════════
run($mysqli,
    "UPDATE fee_groups_feetype SET fee_session_group_id = $fsg_id WHERE fee_session_group_id IS NULL OR fee_session_group_id = 0",
    "Fix fee_groups_feetype.fee_session_group_id NULL/0 → $fsg_id"
);

// ════════════════════════════════════════════════════════════
//  STEP 5 – Fix student_fees_master.student_session_id = 0 → real id
// ════════════════════════════════════════════════════════════
if ($real_session_id) {
    run($mysqli,
        "UPDATE student_fees_master SET student_session_id = $real_session_id WHERE student_session_id = 0",
        "Fix student_fees_master.student_session_id 0 → $real_session_id"
    );
    run($mysqli,
        "UPDATE student_fees_master SET fee_session_group_id = $fsg_id WHERE fee_session_group_id IS NULL OR fee_session_group_id = 0",
        "Fix student_fees_master.fee_session_group_id NULL/0 → $fsg_id"
    );
}

// ════════════════════════════════════════════════════════════
//  STEP 6 – Verify the main fee query used by getStudentFees()
// ════════════════════════════════════════════════════════════
$verify_sql = "SELECT sfm.id, sfm.student_session_id, sfm.fee_session_group_id, fg.name as fee_group,
    fgft.id as fee_groups_feetype_id, fgft.amount, fgft.due_date, ft.type, ft.code,
    IFNULL(sfd.id,0) as student_fees_deposite_id, IFNULL(sfd.amount_detail, 0) as amount_detail
FROM student_fees_master sfm
INNER JOIN fee_session_groups fsg ON fsg.id = sfm.fee_session_group_id
INNER JOIN fee_groups fg ON fg.id = fsg.fee_groups_id
INNER JOIN fee_groups_feetype fgft ON fgft.fee_session_group_id = fsg.id
INNER JOIN feetype ft ON ft.id = fgft.feetype_id
LEFT JOIN student_fees_deposite sfd ON sfd.student_fees_master_id = sfm.id AND sfd.fee_groups_feetype_id = fgft.id
WHERE sfm.student_session_id = " . ($real_session_id ?? 0);

$fee_result = fetch_all($mysqli, $verify_sql);

// ════════════════════════════════════════════════════════════
//  STEP 7 – Show results
// ════════════════════════════════════════════════════════════
?>
<!DOCTYPE html>
<html>
<head>
<title>Fee Structure Fix</title>
<style>
  body { font-family: Arial, sans-serif; padding: 20px; background: #f4f4f4; }
  h1 { color: #333; }
  h2 { color: #555; border-bottom: 2px solid #ddd; padding-bottom: 5px; }
  .ok { background: #d4edda; border-left: 4px solid #28a745; padding: 8px 12px; margin: 6px 0; border-radius: 3px; }
  .error { background: #f8d7da; border-left: 4px solid #dc3545; padding: 8px 12px; margin: 6px 0; border-radius: 3px; }
  .info { background: #d1ecf1; border-left: 4px solid #17a2b8; padding: 8px 12px; margin: 6px 0; border-radius: 3px; }
  pre { background: #fff; padding: 10px; border: 1px solid #ddd; overflow-x: auto; font-size: 12px; }
  table { border-collapse: collapse; width: 100%; background: #fff; }
  th { background: #343a40; color: #fff; padding: 8px 10px; text-align: left; }
  td { padding: 7px 10px; border-bottom: 1px solid #eee; }
  tr:hover td { background: #f8f9fa; }
  .badge-ok { background:#28a745;color:#fff;padding:2px 8px;border-radius:10px;font-size:12px; }
  .badge-err { background:#dc3545;color:#fff;padding:2px 8px;border-radius:10px;font-size:12px; }
</style>
</head>
<body>
<h1>🔧 Fee Structure Fix Report</h1>

<h2>📋 Fix Steps</h2>
<?php foreach ($steps as $s): ?>
  <div class="<?= $s['status'] === 'ok' ? 'ok' : 'error' ?>">
    <strong><?= $s['status'] === 'ok' ? '✅' : '❌' ?> <?= htmlspecialchars($s['label']) ?></strong> — <?= htmlspecialchars($s['msg']) ?>
    <br><small><code><?= htmlspecialchars($s['sql']) ?></code></small>
  </div>
<?php endforeach; ?>

<h2>📊 Current Database State</h2>

<div class="info"><strong>Real student_session_id detected:</strong> <?= $real_session_id ?? '<span style="color:red">NOT FOUND</span>' ?> &nbsp;|&nbsp; <strong>Fee Session Group ID:</strong> <?= $fsg_id ?> &nbsp;|&nbsp; <strong>Current Session:</strong> <?= $current_session_id ?></div>

<h3>student_session</h3>
<pre><?= json_encode($student_sessions, JSON_PRETTY_PRINT) ?></pre>

<h3>fee_groups</h3>
<pre><?= json_encode($fee_groups, JSON_PRETTY_PRINT) ?></pre>

<h3>fee_session_groups</h3>
<pre><?= json_encode($fee_session_groups, JSON_PRETTY_PRINT) ?></pre>

<h3>fee_groups_feetype</h3>
<pre><?= json_encode($fee_groups_feetype, JSON_PRETTY_PRINT) ?></pre>

<h3>student_fees_master</h3>
<pre><?= json_encode($fee_masters, JSON_PRETTY_PRINT) ?></pre>

<h2>✅ Final Verification — Fee Query Result</h2>
<?php if (empty($fee_result)): ?>
  <div class="error">❌ The main fee query returned NO rows. The join chain is still broken. Check the table data above for mismatches.</div>
<?php else: ?>
  <div class="ok">✅ Fee query returned <?= count($fee_result) ?> fee row(s). The data chain is working!</div>
  <table>
    <thead><tr>
      <th>Fee Master ID</th><th>Student Session ID</th><th>Fee Session Group ID</th>
      <th>Fee Group</th><th>Fee Type</th><th>Code</th><th>Amount</th><th>Due Date</th><th>Deposite ID</th>
    </tr></thead>
    <tbody>
    <?php foreach ($fee_result as $fr): ?>
      <tr>
        <td><?= $fr['id'] ?></td>
        <td><?= $fr['student_session_id'] ?></td>
        <td><?= $fr['fee_session_group_id'] ?></td>
        <td><?= $fr['fee_group'] ?></td>
        <td><?= $fr['type'] ?></td>
        <td><?= $fr['code'] ?></td>
        <td><?= $fr['amount'] ?></td>
        <td><?= $fr['due_date'] ?></td>
        <td><?= $fr['student_fees_deposite_id'] ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
<?php endif; ?>

<br>
<div class="ok">
  <strong>✅ Done!</strong> Now refresh your fees page:
  <a href="http://localhost/school/user/user/getfees" target="_blank">http://localhost/school/user/user/getfees</a>
</div>
</body>
</html>
