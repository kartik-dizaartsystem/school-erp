<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ai_assessment_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Save assessment to database
     */
    public function save_assessment($data)
    {
        // Prepare data
		$questionIds = '';
		if (isset($data['questions'])) {
			// Accept either array of IDs or array of objects with id
			$ids = [];
			foreach ((array)$data['questions'] as $q) {
				if (is_array($q) && isset($q['id'])) {
					$ids[] = (string)$q['id'];
				} elseif (is_object($q) && isset($q->id)) {
					$ids[] = (string)$q->id;
				} elseif (is_scalar($q)) {
					$ids[] = (string)$q;
				}
			}
			$questionIds = implode(',', array_filter($ids, static function ($v) { return $v !== ''; }));
		}

		$assessment_data = [
			'title' => isset($data['title']) ? $data['title'] : 'Untitled Assessment',
			'subject' => isset($data['subject']) ? $data['subject'] : 'General',
			'grade' => isset($data['grade']) ? $data['grade'] : '',
			'teacher_id' => isset($data['teacher_id']) ? (int)$data['teacher_id'] : 0,
			'teacher_name' => isset($data['teacher_name']) ? $data['teacher_name'] : 'Unknown',
			'assessment_type' => isset($data['type']) ? $data['type'] : 'test',
			'difficulty' => isset($data['difficulty']) ? $data['difficulty'] : 'medium',
			'question_ids' => $questionIds,
			'created_at' => date('Y-m-d H:i:s'),
			'topics' => isset($data['topics']) ? (is_array($data['topics']) ? json_encode($data['topics']) : (string)$data['topics']) : null,
		];

		$this->db->insert('ai_assessments', $assessment_data);
        return $this->db->insert_id();
    }

    /**
     * Get single assessment by ID
     */
    public function get_assessment($id)
    {
		return $this->db->get_where('ai_assessments', ['id' => $id])->row();
    }

    /**
     * Get all assessments for a teacher
     */
    public function get_teacher_assessments($teacher_id)
    {
        $this->db->order_by('created_at', 'DESC');
		return $this->db->get_where('ai_assessments', ['teacher_id' => $teacher_id])->result();
    }

    /**
     * Delete an assessment
     */
    public function delete_assessment($id)
    {
		return $this->db->delete('ai_assessments', ['id' => $id]);
    }

	/**
	 * Save a manual question to ai_questions table
	 */
	public function save_manual_question($data)
	{
		$record = [
			'title' => isset($data['title']) ? $data['title'] : '',
			'subject' => isset($data['subject']) ? $data['subject'] : '',
			'grade' => isset($data['grade']) ? $data['grade'] : '',
			'question_text' => isset($data['question_text']) ? $data['question_text'] : '',
			'question_type' => isset($data['question_type']) ? $data['question_type'] : 'short',
			'difficulty' => isset($data['difficulty']) ? $data['difficulty'] : 'medium',
			'options' => isset($data['options']) ? (is_array($data['options']) ? json_encode($data['options']) : (string)$data['options']) : null,
			'correct_option' => isset($data['correct_option']) ? (int)$data['correct_option'] : null,
			'teacher_name' => isset($data['teacher_name']) ? $data['teacher_name'] : '',
			'teacher_id' => isset($data['teacher_id']) ? (int)$data['teacher_id'] : 0,
			'is_ai_generated' => 0,
			'assessment_type' => isset($data['assessment_type']) ? $data['assessment_type'] : (isset($data['type']) ? $data['type'] : 'test'),
			'topics' => isset($data['topics']) ? (is_array($data['topics']) ? json_encode($data['topics']) : (string)$data['topics']) : null,
		];

		$this->db->insert('ai_questions', $record);
		return $this->db->insert_id();
	}
}