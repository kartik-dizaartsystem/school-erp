<?php
defined('BASEPATH') or exit('No direct script access allowed');

class School_data_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    /** Retrieve fee details for a student */
    public function get_fees($student_id)
    {
        $this->db->select('feetype.description, fee_groups_feetype.amount, student_fees_master.is_active as status');
        $this->db->from('student_fees_master');
        $this->db->join('fee_session_groups', 'student_fees_master.fee_session_group_id = fee_session_groups.id', 'left');
        $this->db->join('fee_groups_feetype', 'fee_session_groups.fee_groups_id = fee_groups_feetype.fee_groups_id', 'left');
        $this->db->join('feetype', 'fee_groups_feetype.feetype_id = feetype.id', 'left');
        // Currently ignoring $student_id as this is a demo setup from dummy_fees.sql
        $query = $this->db->get();
        return $query ? $query->result_array() : [];
    }

    /** Retrieve attendance records for a student */
    public function get_attendance($student_id)
    {
        if (!$this->db->table_exists('attendance')) return [];
        $this->db->where('student_id', $student_id);
        $query = $this->db->get('attendance'); 
        return $query ? $query->result_array() : [];
    }

    /** Retrieve exam grades for a student */
    public function get_grades($student_id)
    {
        if (!$this->db->table_exists('grades')) return [];
        $this->db->where('student_id', $student_id);
        $query = $this->db->get('grades'); 
        return $query ? $query->result_array() : [];
    }

    /** Retrieve timetable for a student */
    public function get_timetable($student_id)
    {
        if (!$this->db->table_exists('timetables')) return [];
        $this->db->where('student_id', $student_id);
        $query = $this->db->get('timetables'); 
        return $query ? $query->result_array() : [];
    }

    /**
     * Generic answer builder based on detected category.
     * Returns a plain‑text string that will be sent back to the front‑end.
     */
    public function get_answer($question, $category, $student_id)
    {
        switch ($category) {
            case 'fee':
                $fees = $this->get_fees($student_id);
                if (empty($fees)) return 'No fee records found.';
                $lines = [];
                foreach ($fees as $fee) {
                    $lines[] = "{$fee['description']}: {$fee['amount']} (status: {$fee['status']})";
                }
                return "Fee details:\n" . implode("\n", $lines);
            case 'attendance':
                $att = $this->get_attendance($student_id);
                if (empty($att)) return 'No attendance records found.';
                $present = 0; $total = count($att);
                foreach ($att as $day) {
                    if (isset($day['present']) && $day['present']) $present++;
                }
                $percent = $total ? round(($present / $total) * 100, 2) : 0;
                return "Attendance: $present/$total days present ({$percent}%).";
            case 'grade':
                $grades = $this->get_grades($student_id);
                if (empty($grades)) return 'No grade records found.';
                $lines = [];
                foreach ($grades as $g) {
                    $lines[] = "{$g['subject']}: {$g['grade']}";
                }
                return "Exam grades:\n" . implode("\n", $lines);
            case 'timetable':
                $tt = $this->get_timetable($student_id);
                if (empty($tt)) return 'No timetable found.';
                $lines = [];
                foreach ($tt as $slot) {
                    $lines[] = "{$slot['day']} {$slot['period']}: {$slot['subject']} ({$slot['room']})";
                }
                return "Timetable:\n" . implode("\n", $lines);
            case 'subject':
                // Subject list is already handled in controller; fallback
                return 'Subject information is available in the chat.';
            default:
                return 'I could not determine what information you need.';
        }
    }
}
?>
