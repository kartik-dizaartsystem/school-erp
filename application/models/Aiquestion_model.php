<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Aiquestion_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function save_question($data)
    {
		$success = $this->db->insert('ai_questions', $data);
		if (!$success) {
			$error = $this->db->error();
			log_message(
				'error',
				'Failed to insert AI question. SQL: ' . $this->db->last_query() . ' | Error: ' . json_encode($error)
			);
			return false;
		}

		$insertId = $this->db->insert_id();
		
		// If insert_id is 0, try to get the ID by querying the last inserted row
		if ($insertId == 0) {
			// Check if any rows were affected
			if ($this->db->affected_rows() > 0) {
				// Try to get the ID by querying with the unique combination
				// Use question_text and created_at as they should be unique enough
				$query = $this->db->select('id')
					->from('ai_questions')
					->where('question_text', $data['question_text'])
					->where('teacher_id', $data['teacher_id'])
					->where('created_at >=', date('Y-m-d H:i:s', strtotime('-1 minute')))
					->order_by('id', 'DESC')
					->limit(1)
					->get();
				
				if ($query->num_rows() > 0) {
					$row = $query->row();
					$insertId = $row->id;
					log_message('debug', "Retrieved insert ID via query: {$insertId}");
				} else {
					log_message('warning', 'Insert succeeded but could not retrieve ID. Query: ' . $this->db->last_query());
				}
			} else {
				log_message('error', 'Insert reported success but no rows affected. Query: ' . $this->db->last_query());
				return false;
			}
		}
		
		return $insertId > 0 ? $insertId : false;
    }

    public function get_questions($params = [])
    {
        $this->db->select('*');
        $this->db->from('ai_questions');
        
        if (!empty($params['subject'])) {
            $this->db->where('subject', $params['subject']);
        }
        
        if (!empty($params['grade'])) {
            $this->db->where('grade', $params['grade']);
        }
        
        if (!empty($params['teacher_name'])) {
            $this->db->where('teacher_name', $params['teacher_name']);
        }
        
        return $this->db->get()->result_array();
    }
    
    public function search_assessments($params)
    {
        $this->db->select('*');
        $this->db->from('ai_assessments');
        
        // Apply filters only if they are provided and not empty
        if (!empty($params['title']) && trim($params['title']) !== '') {
            $this->db->like('title', trim($params['title']), 'both');
        }
        
        if (!empty($params['subject']) && trim($params['subject']) !== '') {
            $this->db->like('subject', trim($params['subject']), 'both');
        }
        
        if (!empty($params['teacher_name']) && trim($params['teacher_name']) !== '') {
            $this->db->like('teacher_name', trim($params['teacher_name']), 'both');
        }
        
        if (!empty($params['assessment_type']) && trim($params['assessment_type']) !== '') {
            $this->db->where('assessment_type', trim($params['assessment_type']));
        }
        
        if (!empty($params['from_date']) && trim($params['from_date']) !== '') {
            // Handle different date formats
            $fromDate = date('Y-m-d', strtotime($params['from_date']));
            if ($fromDate !== false && $fromDate !== '1970-01-01') {
                $this->db->where('DATE(created_at) >=', $fromDate);
            }
        }
        
        if (!empty($params['to_date']) && trim($params['to_date']) !== '') {
            // Handle different date formats
            $toDate = date('Y-m-d', strtotime($params['to_date']));
            if ($toDate !== false && $toDate !== '1970-01-01') {
                $this->db->where('DATE(created_at) <=', $toDate);
            }
        }
        
        $this->db->order_by('created_at', 'DESC');
        
        $query = $this->db->get();
        $results = $query->result_array();
        
        // Log the query for debugging
        log_message('debug', 'Search query: ' . $this->db->last_query());
        log_message('debug', 'Found ' . count($results) . ' assessments');
        
        return $results;
    }
}