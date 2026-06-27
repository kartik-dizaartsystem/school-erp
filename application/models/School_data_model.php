<?php
defined('BASEPATH') or exit('No direct script access allowed');

class School_data_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    // ─── Helper: Get current session ID ───
    private function get_current_session()
    {
        $this->db->select('id');
        $this->db->from('sessions');
        $this->db->order_by('id', 'DESC');
        $row = $this->db->get()->row_array();
        return $row ? $row['id'] : null;
    }

    // ─── Helper: Get student enrollment info ───
    private function get_enrollment($student_id)
    {
        $this->db->select('student_session.id as student_session_id, student_session.class_id, student_session.section_id, classes.class, sections.section');
        $this->db->from('student_session');
        $this->db->join('classes', 'student_session.class_id = classes.id', 'left');
        $this->db->join('sections', 'student_session.section_id = sections.id', 'left');
        $this->db->where('student_session.student_id', $student_id);
        $session_id = $this->get_current_session();
        if ($session_id) {
            $this->db->where('student_session.session_id', $session_id);
        }
        return $this->db->get()->row_array();
    }

    // ═══════════════════════════════════════════════
    //  DATA RETRIEVAL METHODS
    // ═══════════════════════════════════════════════

    /** Retrieve fee details for a student */
    public function get_fees($student_id)
    {
        $this->db->select('feetype.description, fee_groups_feetype.amount, student_fees_master.is_active as status');
        $this->db->from('student_fees_master');
        $this->db->join('fee_session_groups', 'student_fees_master.fee_session_group_id = fee_session_groups.id', 'left');
        $this->db->join('fee_groups_feetype', 'fee_session_groups.fee_groups_id = fee_groups_feetype.fee_groups_id', 'left');
        $this->db->join('feetype', 'fee_groups_feetype.feetype_id = feetype.id', 'left');
        $this->db->where('student_fees_master.student_id', $student_id);
        $query = $this->db->get();
        return $query ? $query->result_array() : [];
    }

    /** Retrieve attendance records for a student */
    public function get_attendance($student_id)
    {
        $enrollment = $this->get_enrollment($student_id);
        if (empty($enrollment)) return [];

        $this->db->select('student_attendences.date, attendence_type.type');
        $this->db->from('student_attendences');
        $this->db->join('attendence_type', 'student_attendences.attendence_type_id = attendence_type.id', 'left');
        $this->db->where('student_attendences.student_session_id', $enrollment['student_session_id']);
        $this->db->order_by('student_attendences.date', 'DESC');
        $query = $this->db->get();
        return $query ? $query->result_array() : [];
    }

    /** Retrieve subjects for a student via class enrollment */
    public function get_subjects($student_id)
    {
        $enrollment = $this->get_enrollment($student_id);

        if (!empty($enrollment) && !empty($enrollment['class_id'])) {
            $class_id   = $enrollment['class_id'];
            $section_id = isset($enrollment['section_id']) ? $enrollment['section_id'] : null;

            $this->db->select('id');
            $this->db->from('class_sections');
            $this->db->where('class_id', $class_id);
            if ($section_id !== null) {
                $this->db->where('section_id', $section_id);
            }
            $class_section = $this->db->get()->row_array();

            if (!empty($class_section)) {
                $this->db->select('subject_group_id');
                $this->db->from('subject_group_class_sections');
                $this->db->where('class_section_id', $class_section['id']);
                $groups = $this->db->get()->result_array();

                if (!empty($groups)) {
                    $group_ids = array_column($groups, 'subject_group_id');

                    $this->db->select('subject_id');
                    $this->db->from('subject_group_subjects');
                    $this->db->where_in('subject_group_id', $group_ids);
                    $subject_ids_result = $this->db->get()->result_array();
                    $subject_ids = array_column($subject_ids_result, 'subject_id');

                    if (!empty($subject_ids)) {
                        $this->db->select('id, name, code, type');
                        $this->db->from('subjects');
                        $this->db->where_in('id', array_unique($subject_ids));
                        $this->db->order_by('name', 'ASC');
                        $query = $this->db->get();
                        $results = $query ? $query->result_array() : [];
                        if (!empty($results)) {
                            return $results;
                        }
                    }
                }
            }
        }

        // Fallback: return all subjects
        $this->db->select('id, name, code, type');
        $this->db->from('subjects');
        $this->db->order_by('name', 'ASC');
        $query = $this->db->get();
        return $query ? $query->result_array() : [];
    }

    /** Retrieve student profile */
    public function get_profile($student_id)
    {
        $this->db->select('students.*, classes.class, sections.section');
        $this->db->from('students');
        $this->db->join('student_session', 'students.id = student_session.student_id', 'left');
        $this->db->join('classes', 'student_session.class_id = classes.id', 'left');
        $this->db->join('sections', 'student_session.section_id = sections.id', 'left');
        $this->db->where('students.id', $student_id);
        $session_id = $this->get_current_session();
        if ($session_id) {
            $this->db->where('student_session.session_id', $session_id);
        }
        $query = $this->db->get();
        return $query ? $query->row_array() : [];
    }

    /** Retrieve class teacher info */
    public function get_class_teacher($student_id)
    {
        $enrollment = $this->get_enrollment($student_id);
        if (empty($enrollment)) return [];

        $session_id = $this->get_current_session();
        $this->db->select('staff.name, staff.surname, staff.contact_no, staff.email, staff.qualification');
        $this->db->from('class_teacher');
        $this->db->join('staff', 'class_teacher.staff_id = staff.id');
        $this->db->where('class_teacher.class_id', $enrollment['class_id']);
        $this->db->where('class_teacher.section_id', $enrollment['section_id']);
        if ($session_id) {
            $this->db->where('class_teacher.session_id', $session_id);
        }
        $query = $this->db->get();
        return $query ? $query->result_array() : [];
    }

    /** Retrieve subject teachers for a student's class */
    public function get_subject_teachers($student_id)
    {
        $enrollment = $this->get_enrollment($student_id);
        if (empty($enrollment)) return [];

        $session_id = $this->get_current_session();
        $this->db->select('DISTINCT(staff.id), staff.name, staff.surname, subjects.name as subject_name');
        $this->db->from('subject_timetable');
        $this->db->join('staff', 'subject_timetable.staff_id = staff.id');
        $this->db->join('subject_group_subjects', 'subject_timetable.subject_group_subject_id = subject_group_subjects.id');
        $this->db->join('subjects', 'subject_group_subjects.subject_id = subjects.id');
        $this->db->where('subject_timetable.class_id', $enrollment['class_id']);
        $this->db->where('subject_timetable.section_id', $enrollment['section_id']);
        if ($session_id) {
            $this->db->where('subject_timetable.session_id', $session_id);
        }
        $this->db->group_by('staff.id, subjects.name');
        $query = $this->db->get();
        return $query ? $query->result_array() : [];
    }

    /** Retrieve class info and student count */
    public function get_class_info($student_id)
    {
        $enrollment = $this->get_enrollment($student_id);
        if (empty($enrollment)) return [];

        $session_id = $this->get_current_session();
        $this->db->from('student_session');
        $this->db->where('class_id', $enrollment['class_id']);
        $this->db->where('section_id', $enrollment['section_id']);
        if ($session_id) {
            $this->db->where('session_id', $session_id);
        }
        $student_count = $this->db->count_all_results();

        // Get student's own roll number
        $this->db->select('roll_no, admission_no');
        $this->db->from('students');
        $this->db->where('id', $student_id);
        $student = $this->db->get()->row_array();

        return [
            'class' => $enrollment['class'],
            'section' => $enrollment['section'],
            'total_students' => $student_count,
            'roll_no' => $student ? $student['roll_no'] : '',
            'admission_no' => $student ? $student['admission_no'] : ''
        ];
    }

    /** Retrieve homework for a student's class */
    public function get_homework($student_id)
    {
        $enrollment = $this->get_enrollment($student_id);
        if (empty($enrollment)) return [];

        $this->db->select('homework.description, homework.homework_date, homework.submit_date, subjects.name as subject_name, CONCAT(staff.name, " ", staff.surname) as teacher_name');
        $this->db->from('homework');
        $this->db->join('subjects', 'homework.subject_id = subjects.id', 'left');
        $this->db->join('staff', 'homework.staff_id = staff.id', 'left');
        $this->db->where('homework.class_id', $enrollment['class_id']);
        $this->db->where('homework.section_id', $enrollment['section_id']);
        $this->db->order_by('homework.homework_date', 'DESC');
        $this->db->limit(10);
        $query = $this->db->get();
        return $query ? $query->result_array() : [];
    }

    /** Retrieve notices / announcements */
    public function get_notices()
    {
        $this->db->select('title, message, date, publish_date');
        $this->db->from('send_notification');
        $this->db->where('is_active', 'yes');
        $this->db->where('visible_student', 'yes');
        $this->db->order_by('id', 'DESC');
        $this->db->limit(5);
        $query = $this->db->get();
        return $query ? $query->result_array() : [];
    }

    /** Retrieve upcoming events */
    public function get_events()
    {
        $this->db->select('event_title, event_description, start_date, end_date, event_type');
        $this->db->from('events');
        $this->db->where('is_active', 'yes');
        $this->db->where('start_date >=', date('Y-m-d'));
        $this->db->order_by('start_date', 'ASC');
        $this->db->limit(5);
        $query = $this->db->get();

        $results = $query ? $query->result_array() : [];

        // If no upcoming events, show recent ones
        if (empty($results)) {
            $this->db->select('event_title, event_description, start_date, end_date, event_type');
            $this->db->from('events');
            $this->db->where('is_active', 'yes');
            $this->db->order_by('start_date', 'DESC');
            $this->db->limit(5);
            $query = $this->db->get();
            $results = $query ? $query->result_array() : [];
        }

        return $results;
    }

    /** Retrieve issued library books for a student */
    public function get_library_books($student_id)
    {
        // First find the library member id for this student
        $this->db->select('id');
        $this->db->from('libarary_members');
        $this->db->where('member_id', $student_id);
        $this->db->where('member_type', 'student');
        $member = $this->db->get()->row_array();

        if (empty($member)) return [];

        $this->db->select('books.book_title, books.author, book_issues.issue_date, book_issues.duereturn_date, book_issues.return_date, book_issues.is_returned');
        $this->db->from('book_issues');
        $this->db->join('books', 'book_issues.book_id = books.id', 'left');
        $this->db->where('book_issues.member_id', $member['id']);
        $this->db->order_by('book_issues.issue_date', 'DESC');
        $this->db->limit(10);
        $query = $this->db->get();
        return $query ? $query->result_array() : [];
    }

    /** Retrieve transport info for a student */
    public function get_transport($student_id)
    {
        $this->db->select('transport_route.route_title, vehicles.vehicle_no, vehicles.vehicle_model, vehicles.driver_name, vehicles.driver_contact, pickup_point.name as pickup_point');
        $this->db->from('student_session');
        $this->db->join('vehicle_routes', 'student_session.vehroute_id = vehicle_routes.id', 'left');
        $this->db->join('transport_route', 'vehicle_routes.route_id = transport_route.id', 'left');
        $this->db->join('vehicles', 'vehicle_routes.vehicle_id = vehicles.id', 'left');
        $this->db->join('route_pickup_point', 'student_session.route_pickup_point_id = route_pickup_point.id', 'left');
        $this->db->join('pickup_point', 'route_pickup_point.pickup_point_id = pickup_point.id', 'left');
        $this->db->where('student_session.student_id', $student_id);
        $session_id = $this->get_current_session();
        if ($session_id) {
            $this->db->where('student_session.session_id', $session_id);
        }
        $query = $this->db->get();
        return $query ? $query->row_array() : [];
    }

    /** Retrieve hostel info for a student */
    public function get_hostel($student_id)
    {
        $this->db->select('hostel.hostel_name, hostel_rooms.room_no, room_types.room_type');
        $this->db->from('students');
        $this->db->join('hostel_rooms', 'students.hostel_room_id = hostel_rooms.id', 'left');
        $this->db->join('hostel', 'hostel_rooms.hostel_id = hostel.id', 'left');
        $this->db->join('room_types', 'hostel_rooms.room_type_id = room_types.id', 'left');
        $this->db->where('students.id', $student_id);
        $query = $this->db->get();
        return $query ? $query->row_array() : [];
    }

    /** Retrieve timetable for a student's class */
    public function get_timetable_data($student_id)
    {
        $enrollment = $this->get_enrollment($student_id);
        if (empty($enrollment)) return [];

        $session_id = $this->get_current_session();
        $this->db->select('subject_timetable.day, subject_timetable.time_from, subject_timetable.time_to, subject_timetable.room_no, subjects.name as subject_name, CONCAT(staff.name, " ", staff.surname) as teacher_name');
        $this->db->from('subject_timetable');
        $this->db->join('subject_group_subjects', 'subject_timetable.subject_group_subject_id = subject_group_subjects.id', 'left');
        $this->db->join('subjects', 'subject_group_subjects.subject_id = subjects.id', 'left');
        $this->db->join('staff', 'subject_timetable.staff_id = staff.id', 'left');
        $this->db->where('subject_timetable.class_id', $enrollment['class_id']);
        $this->db->where('subject_timetable.section_id', $enrollment['section_id']);
        if ($session_id) {
            $this->db->where('subject_timetable.session_id', $session_id);
        }
        $this->db->order_by("FIELD(subject_timetable.day, 'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday')", '', false);
        $this->db->order_by('subject_timetable.time_from', 'ASC');
        $query = $this->db->get();
        return $query ? $query->result_array() : [];
    }

    /** Retrieve exam schedule for a student */
    public function get_exams($student_id)
    {
        $enrollment = $this->get_enrollment($student_id);
        if (empty($enrollment)) return [];

        // Try exam_group approach (newer schema)
        $this->db->select('exams.name as exam_name, exam_schedules.date_of_exam, exam_schedules.start_to, exam_schedules.end_from, exam_schedules.room_no, exam_schedules.full_marks, exam_schedules.passing_marks');
        $this->db->from('exam_schedules');
        $this->db->join('exams', 'exam_schedules.exam_id = exams.id', 'left');
        $session_id = $this->get_current_session();
        if ($session_id) {
            $this->db->where('exam_schedules.session_id', $session_id);
        }
        $this->db->order_by('exam_schedules.date_of_exam', 'ASC');
        $this->db->limit(10);
        $query = $this->db->get();
        return $query ? $query->result_array() : [];
    }

    /** Retrieve online exams for a student */
    public function get_online_exams($student_id)
    {
        $enrollment = $this->get_enrollment($student_id);
        if (empty($enrollment)) return [];

        $this->db->select('onlineexam.exam, onlineexam.exam_from, onlineexam.exam_to, onlineexam.duration, onlineexam.passing_percentage, onlineexam.description');
        $this->db->from('onlineexam_students');
        $this->db->join('onlineexam', 'onlineexam_students.onlineexam_id = onlineexam.id');
        $this->db->where('onlineexam_students.student_session_id', $enrollment['student_session_id']);
        $this->db->where('onlineexam.is_active', '1');
        $this->db->order_by('onlineexam.exam_from', 'DESC');
        $this->db->limit(5);
        $query = $this->db->get();
        return $query ? $query->result_array() : [];
    }

    /** Retrieve leave applications for a student */
    public function get_leave_status($student_id)
    {
        $this->db->select('student_applyleave.*');
        $this->db->from('student_applyleave');
        $this->db->where('student_id', $student_id);
        $this->db->order_by('id', 'DESC');
        $this->db->limit(5);
        $query = $this->db->get();
        return $query ? $query->result_array() : [];
    }

    // ═══════════════════════════════════════════════
    //  ANSWER BUILDER
    // ═══════════════════════════════════════════════

    /**
     * Generic answer builder based on detected category.
     * Returns a plain‑text string that will be sent back to the front‑end.
     */
    public function get_answer($question, $category, $student_id)
    {
        switch ($category) {

            // ─── Fees ───
            case 'fee':
                $fees = $this->get_fees($student_id);
                if (empty($fees)) return 'No fee records found for your account.';
                $lines = [];
                $total = 0;
                foreach ($fees as $fee) {
                    $status = ($fee['status'] == 1 || $fee['status'] == 'yes') ? '✅ Active' : '⏳ Pending';
                    $lines[] = "• {$fee['description']}: ₹{$fee['amount']} ({$status})";
                    $total += floatval($fee['amount']);
                }
                return "💰 **Fee Details:**\n" . implode("\n", $lines) . "\n\n**Total: ₹" . number_format($total, 2) . "**";

            // ─── Attendance ───
            case 'attendance':
                $att = $this->get_attendance($student_id);
                if (empty($att)) return 'No attendance records found.';
                $present = 0; $absent = 0; $late = 0; $total = count($att);
                foreach ($att as $day) {
                    $type = strtolower($day['type'] ?? '');
                    if ($type === 'present') $present++;
                    elseif ($type === 'absent') $absent++;
                    elseif ($type === 'late') $late++;
                }
                $percent = $total ? round(($present / $total) * 100, 1) : 0;
                $response = "📅 **Attendance Summary:**\n";
                $response .= "• Total Days: {$total}\n";
                $response .= "• Present: {$present} ✅\n";
                $response .= "• Absent: {$absent} ❌\n";
                if ($late > 0) $response .= "• Late: {$late} ⏰\n";
                $response .= "• Attendance: **{$percent}%**";
                if ($percent >= 90) $response .= " 🌟 Excellent!";
                elseif ($percent >= 75) $response .= " 👍 Good";
                elseif ($percent < 75) $response .= " ⚠️ Needs improvement";
                return $response;

            // ─── Subjects ───
            case 'subject':
                $subjects = $this->get_subjects($student_id);
                if (empty($subjects)) return 'No subjects found for your class.';
                $lines = [];
                foreach ($subjects as $i => $s) {
                    $line = ($i + 1) . '. ' . $s['name'];
                    if (!empty($s['code'])) $line .= ' (' . $s['code'] . ')';
                    if (!empty($s['type'])) $line .= ' - ' . ucfirst($s['type']);
                    $lines[] = $line;
                }
                return "📚 **Your Subjects (" . count($subjects) . "):**\n" . implode("\n", $lines);

            // ─── Profile ───
            case 'profile':
                $profile = $this->get_profile($student_id);
                if (empty($profile)) return 'Could not find your profile information.';
                $name = trim(($profile['firstname'] ?? '') . ' ' . ($profile['middlename'] ?? '') . ' ' . ($profile['lastname'] ?? ''));
                $response = "👤 **Student Profile:**\n";
                $response .= "• Name: **{$name}**\n";
                if (!empty($profile['admission_no'])) $response .= "• Admission No: {$profile['admission_no']}\n";
                if (!empty($profile['roll_no'])) $response .= "• Roll No: {$profile['roll_no']}\n";
                if (!empty($profile['class'])) $response .= "• Class: {$profile['class']}";
                if (!empty($profile['section'])) $response .= " ({$profile['section']})";
                $response .= "\n";
                if (!empty($profile['dob'])) $response .= "• Date of Birth: {$profile['dob']}\n";
                if (!empty($profile['gender'])) $response .= "• Gender: " . ucfirst($profile['gender']) . "\n";
                if (!empty($profile['email'])) $response .= "• Email: {$profile['email']}\n";
                if (!empty($profile['mobileno'])) $response .= "• Mobile: {$profile['mobileno']}\n";
                if (!empty($profile['father_name'])) $response .= "• Father: {$profile['father_name']}\n";
                if (!empty($profile['mother_name'])) $response .= "• Mother: {$profile['mother_name']}\n";
                if (!empty($profile['guardian_name'])) $response .= "• Guardian: {$profile['guardian_name']}\n";
                if (!empty($profile['blood_group'])) $response .= "• Blood Group: {$profile['blood_group']}\n";
                return $response;

            // ─── Teacher ───
            case 'teacher':
                $class_teacher = $this->get_class_teacher($student_id);
                $subject_teachers = $this->get_subject_teachers($student_id);

                $response = "👨‍🏫 **Your Teachers:**\n\n";

                if (!empty($class_teacher)) {
                    $response .= "**Class Teacher:**\n";
                    foreach ($class_teacher as $t) {
                        $response .= "• " . $t['name'] . ' ' . $t['surname'];
                        if (!empty($t['contact_no'])) $response .= " (📞 {$t['contact_no']})";
                        $response .= "\n";
                    }
                }

                if (!empty($subject_teachers)) {
                    $response .= "\n**Subject Teachers:**\n";
                    foreach ($subject_teachers as $t) {
                        $response .= "• {$t['subject_name']}: {$t['name']} {$t['surname']}\n";
                    }
                }

                if (empty($class_teacher) && empty($subject_teachers)) {
                    return 'No teacher information found for your class.';
                }
                return $response;

            // ─── Class Info ───
            case 'class_info':
                $info = $this->get_class_info($student_id);
                if (empty($info)) return 'Could not find your class information.';
                $response = "🏫 **Class Information:**\n";
                $response .= "• Class: **{$info['class']}**\n";
                $response .= "• Section: **{$info['section']}**\n";
                $response .= "• Total Students: {$info['total_students']}\n";
                if (!empty($info['roll_no'])) $response .= "• Your Roll No: {$info['roll_no']}\n";
                if (!empty($info['admission_no'])) $response .= "• Your Admission No: {$info['admission_no']}\n";
                return $response;

            // ─── Homework ───
            case 'homework':
                $homework = $this->get_homework($student_id);
                if (empty($homework)) return 'No homework found for your class.';
                $lines = [];
                foreach ($homework as $i => $hw) {
                    $subject = $hw['subject_name'] ?? 'General';
                    $due = $hw['submit_date'] ?? 'N/A';
                    $desc = strlen($hw['description']) > 100 ? substr($hw['description'], 0, 100) . '...' : $hw['description'];
                    $lines[] = ($i + 1) . ". **{$subject}** (Due: {$due})\n   {$desc}";
                }
                return "📝 **Homework / Assignments:**\n" . implode("\n\n", $lines);

            // ─── Timetable ───
            case 'timetable':
                $timetable = $this->get_timetable_data($student_id);
                if (empty($timetable)) return 'No timetable found for your class.';

                // Group by day
                $by_day = [];
                foreach ($timetable as $slot) {
                    $day = $slot['day'] ?? 'Unknown';
                    $by_day[$day][] = $slot;
                }

                $response = "📋 **Class Timetable:**\n";
                foreach ($by_day as $day => $slots) {
                    $response .= "\n**{$day}:**\n";
                    foreach ($slots as $slot) {
                        $time = '';
                        if (!empty($slot['time_from']) && !empty($slot['time_to'])) {
                            $time = "{$slot['time_from']} - {$slot['time_to']}";
                        }
                        $response .= "  • {$slot['subject_name']}";
                        if ($time) $response .= " ({$time})";
                        if (!empty($slot['room_no'])) $response .= " [Room: {$slot['room_no']}]";
                        $response .= "\n";
                    }
                }
                return $response;

            // ─── Exam ───
            case 'exam':
                $exams = $this->get_exams($student_id);
                if (empty($exams)) return 'No exam information found.';
                $lines = [];
                foreach ($exams as $i => $exam) {
                    $line = ($i + 1) . ". ";
                    if (!empty($exam['exam_name'])) $line .= "**{$exam['exam_name']}**";
                    if (!empty($exam['date_of_exam'])) $line .= " - {$exam['date_of_exam']}";
                    if (!empty($exam['start_to']) && !empty($exam['end_from'])) {
                        $line .= " ({$exam['start_to']} to {$exam['end_from']})";
                    }
                    if (!empty($exam['full_marks'])) $line .= " | Full Marks: {$exam['full_marks']}";
                    $lines[] = $line;
                }
                return "📊 **Exam Schedule:**\n" . implode("\n", $lines);

            // ─── Online Exam ───
            case 'online_exam':
                $exams = $this->get_online_exams($student_id);
                if (empty($exams)) return 'No online exams found.';
                $lines = [];
                foreach ($exams as $i => $exam) {
                    $line = ($i + 1) . ". **{$exam['exam']}**";
                    if (!empty($exam['exam_from'])) $line .= "\n   From: {$exam['exam_from']}";
                    if (!empty($exam['exam_to'])) $line .= " | To: {$exam['exam_to']}";
                    if (!empty($exam['duration'])) $line .= " | Duration: {$exam['duration']}";
                    $lines[] = $line;
                }
                return "💻 **Online Exams:**\n" . implode("\n\n", $lines);

            // ─── Notices ───
            case 'notice':
                $notices = $this->get_notices();
                if (empty($notices)) return 'No notices or announcements at this time.';
                $lines = [];
                foreach ($notices as $i => $n) {
                    $date = $n['date'] ?? $n['publish_date'] ?? '';
                    $msg = strlen($n['message']) > 120 ? substr($n['message'], 0, 120) . '...' : $n['message'];
                    $lines[] = ($i + 1) . ". **{$n['title']}** ({$date})\n   {$msg}";
                }
                return "📢 **School Notices:**\n" . implode("\n\n", $lines);

            // ─── Events ───
            case 'event':
                $events = $this->get_events();
                if (empty($events)) return 'No events found.';
                $lines = [];
                foreach ($events as $i => $e) {
                    $line = ($i + 1) . ". **{$e['event_title']}**";
                    if (!empty($e['start_date'])) $line .= " ({$e['start_date']}";
                    if (!empty($e['end_date']) && $e['end_date'] !== $e['start_date']) $line .= " to {$e['end_date']}";
                    $line .= ")";
                    if (!empty($e['event_description'])) {
                        $desc = strlen($e['event_description']) > 100 ? substr($e['event_description'], 0, 100) . '...' : $e['event_description'];
                        $line .= "\n   {$desc}";
                    }
                    $lines[] = $line;
                }
                return "🎉 **School Events:**\n" . implode("\n\n", $lines);

            // ─── Library ───
            case 'library':
                $books = $this->get_library_books($student_id);
                if (empty($books)) return 'No library books issued to you currently.';
                $lines = [];
                foreach ($books as $i => $b) {
                    $status = ($b['is_returned'] == 1) ? '✅ Returned' : '📖 Issued';
                    $line = ($i + 1) . ". **{$b['book_title']}**";
                    if (!empty($b['author'])) $line .= " by {$b['author']}";
                    $line .= " [{$status}]";
                    if (!empty($b['duereturn_date']) && $b['is_returned'] != 1) {
                        $line .= "\n   Due: {$b['duereturn_date']}";
                    }
                    $lines[] = $line;
                }
                return "📖 **Library Books:**\n" . implode("\n", $lines);

            // ─── Transport ───
            case 'transport':
                $transport = $this->get_transport($student_id);
                if (empty($transport) || empty($transport['route_title'])) {
                    return 'No transport information found. You may not be assigned to any bus route.';
                }
                $response = "🚌 **Transport Details:**\n";
                $response .= "• Route: **{$transport['route_title']}**\n";
                if (!empty($transport['vehicle_no'])) $response .= "• Vehicle No: {$transport['vehicle_no']}\n";
                if (!empty($transport['vehicle_model'])) $response .= "• Vehicle: {$transport['vehicle_model']}\n";
                if (!empty($transport['driver_name'])) $response .= "• Driver: {$transport['driver_name']}\n";
                if (!empty($transport['driver_contact'])) $response .= "• Driver Contact: 📞 {$transport['driver_contact']}\n";
                if (!empty($transport['pickup_point'])) $response .= "• Pickup Point: {$transport['pickup_point']}\n";
                return $response;

            // ─── Hostel ───
            case 'hostel':
                $hostel = $this->get_hostel($student_id);
                if (empty($hostel) || empty($hostel['hostel_name'])) {
                    return 'No hostel information found. You may not be assigned to any hostel room.';
                }
                $response = "🏠 **Hostel Details:**\n";
                $response .= "• Hostel: **{$hostel['hostel_name']}**\n";
                if (!empty($hostel['room_no'])) $response .= "• Room No: {$hostel['room_no']}\n";
                if (!empty($hostel['room_type'])) $response .= "• Room Type: {$hostel['room_type']}\n";
                return $response;

            // ─── Leave Status ───
            case 'leave':
                $leaves = $this->get_leave_status($student_id);
                if (empty($leaves)) return 'No leave applications found.';
                $lines = [];
                foreach ($leaves as $i => $l) {
                    $status = isset($l['status']) ? ucfirst($l['status']) : 'Pending';
                    $line = ($i + 1) . ". {$l['from_date']} to {$l['to_date']}";
                    if (!empty($l['reason'])) $line .= " - {$l['reason']}";
                    $line .= " [{$status}]";
                    $lines[] = $line;
                }
                return "📋 **Leave Applications:**\n" . implode("\n", $lines);

            // ─── Help ───
            case 'help':
                return "I can help you with the following:\n\n"
                    . "📚 **\"What are my subjects?\"** - See your enrolled subjects\n"
                    . "💰 **\"Show my fees\"** - View fee details\n"
                    . "📅 **\"Show my attendance\"** - Check attendance record\n"
                    . "📝 **\"Show my homework\"** - View pending assignments\n"
                    . "🏫 **\"What is my class?\"** - Class & section info\n"
                    . "👨‍🏫 **\"Who is my teacher?\"** - Teacher information\n"
                    . "📊 **\"Show my exams\"** - Exam schedule\n"
                    . "📋 **\"Show my timetable\"** - Class schedule\n"
                    . "📢 **\"Any notices?\"** - School announcements\n"
                    . "📖 **\"My library books\"** - Issued books\n"
                    . "🚌 **\"My bus route\"** - Transport details\n"
                    . "🎉 **\"Any events?\"** - Upcoming events\n"
                    . "👤 **\"Show my profile\"** - Personal information\n"
                    . "🏠 **\"My hostel info\"** - Hostel details\n";

            default:
                return 'I could not determine what information you need. Type "help" to see what I can assist with.';
        }
    }
}
?>
