<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Subject_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get($id = null)
    {
        $this->db->select()->from('subjects');
        if ($id != null) {
            $this->db->where('id', $id);
            return $this->db->get()->row_array();
        } else {
            return $this->db->get()->result_array();
        }
    }

    public function get_subjects_by_student($student_id)
    {
        // 1. Get student's class_id, section_id from student_session
        $this->db->select('class_id, section_id');
        $this->db->from('student_session');
        $this->db->where('student_id', $student_id);
        // Optionally filter by current session if you have session_id in student_session
        // $this->db->where('session_id', $this->session->userdata('session_id'));
        $enrollment = $this->db->get()->row_array();

        if (!$enrollment || empty($enrollment['class_id'])) {
            return [];
        }

        $class_id   = $enrollment['class_id'];
        $section_id = $enrollment['section_id'] ?? null;

        // 2. Get the class_section_id from class_sections
        $this->db->select('id');
        $this->db->from('class_sections');
        $this->db->where('class_id', $class_id);
        if ($section_id !== null) {
            $this->db->where('section_id', $section_id);
        }
        // Only active class-sections (if 'is_active' column exists)
        $this->db->where('is_active', 'yes'); // or '1' if it's integer
        $class_section = $this->db->get()->row_array();

        if (!$class_section) {
            return [];
        }

        $class_section_id = $class_section['id'];

        // 3. Get subject_group_id(s) from subject_group_class_sections
        $this->db->select('subject_group_id');
        $this->db->from('subject_group_class_sections');
        $this->db->where('class_section_id', $class_section_id);
        $this->db->where('is_active', 1); // or 'yes' depending on column type
        $groups = $this->db->get()->result_array();

        if (empty($groups)) {
            return [];
        }

        $group_ids = array_column($groups, 'subject_group_id');

        // 4. Get subject_ids from subject_group_subjects
        $this->db->select('subject_id');
        $this->db->from('subject_group_subjects');
        $this->db->where_in('subject_group_id', $group_ids);
        $subject_ids_result = $this->db->get()->result_array();
        $subject_ids = array_column($subject_ids_result, 'subject_id');

        if (empty($subject_ids)) {
            return [];
        }

        // 5. Get subject names from subjects table
        //    Change 'name' to 'subject_name' if that is the column name
        $this->db->select('name AS subject_name');
        $this->db->from('subjects');
        $this->db->where_in('id', $subject_ids);
        $query = $this->db->get();

        return $query->result_array();
    }
}
