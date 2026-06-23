<?php
$mysqli = new mysqli("localhost", "root", "", "dizaartdemo_new_school");
if ($mysqli->connect_errno) {
    die("Connection failed: " . $mysqli->connect_error);
}
// Get student_session_id for Demo Student
$res = $mysqli->query("SELECT id FROM student_session LIMIT 1");
$row = $res->fetch_assoc();
$student_session_id = $row['id'];
echo "Student Session ID: $student_session_id\n";

$sql = "SELECT student_fees_master.*,fee_groups.name FROM student_fees_master INNER JOIN fee_session_groups on student_fees_master.fee_session_group_id=fee_session_groups.id INNER JOIN fee_groups on fee_groups.id=fee_session_groups.fee_groups_id WHERE student_session_id = " . $student_session_id . " ORDER BY student_fees_master.id";
$res = $mysqli->query($sql);
while($row = $res->fetch_assoc()) {
    echo "Fee Master ID: " . $row['id'] . ", Group ID: " . $row['fee_session_group_id'] . "\n";
    $q2 = "SELECT fee_groups_feetype.*,feetype.type,feetype.code FROM fee_groups_feetype INNER JOIN feetype on feetype.id=fee_groups_feetype.feetype_id WHERE fee_groups_feetype.fee_groups_id=(SELECT fee_groups_id FROM fee_session_groups WHERE id=".$row['fee_session_group_id'].")";
    $res2 = $mysqli->query($q2);
    while($row2 = $res2->fetch_assoc()) {
        echo "  - Fee Type: " . $row2['type'] . "\n";
    }
}
