<?php
// test5.php - Native DB query replicating getStudentFees
$mysqli = new mysqli("localhost", "root", "", "dizaartdemo_new_school");

// getStudentFees query
$sql = "SELECT student_fees_master.*,fee_groups.name FROM student_fees_master INNER JOIN fee_session_groups on student_fees_master.fee_session_group_id=fee_session_groups.id INNER JOIN fee_groups on fee_groups.id=fee_session_groups.fee_groups_id WHERE student_session_id = 0 ORDER BY student_fees_master.id";
$res = $mysqli->query($sql);
$student_due_fee = [];
while($row = $res->fetch_assoc()) {
    // getDueFeeByFeeSessionGroup query
    $sql2 = "SELECT student_fees_master.*,fee_groups_feetype.id as fee_groups_feetype_id,fee_groups_feetype.amount,fee_groups_feetype.due_date,fee_groups_feetype.fine_amount,fee_groups_feetype.fee_groups_id,fee_groups.name,fee_groups_feetype.feetype_id,feetype.code,feetype.type, IFNULL(student_fees_deposite.id,0) as student_fees_deposite_id, IFNULL(student_fees_deposite.amount_detail,0) as amount_detail FROM student_fees_master INNER JOIN fee_session_groups on fee_session_groups.id = student_fees_master.fee_session_group_id INNER JOIN fee_groups_feetype on fee_groups_feetype.fee_session_group_id = fee_session_groups.id INNER JOIN fee_groups on fee_groups.id=fee_groups_feetype.fee_groups_id INNER JOIN feetype on feetype.id=fee_groups_feetype.feetype_id LEFT JOIN student_fees_deposite on student_fees_deposite.student_fees_master_id=student_fees_master.id and student_fees_deposite.fee_groups_feetype_id=fee_groups_feetype.id WHERE student_fees_master.fee_session_group_id =".$row['fee_session_group_id']." and student_fees_master.id=".$row['id']." order by fee_groups_feetype.due_date ASC";
    $res2 = $mysqli->query($sql2);
    $fees = [];
    while($row2 = $res2->fetch_assoc()) {
        $fees[] = $row2;
    }
    $row['fees'] = $fees;
    $student_due_fee[] = $row;
}

echo json_encode($student_due_fee, JSON_PRETTY_PRINT);
