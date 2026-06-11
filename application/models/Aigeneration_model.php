<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Aigeneration_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function get_subjects() {
        return $this->db->get('subjects')->result_array();
    }

    public function get_grades() {
        return $this->db->order_by('level, name')->get('grades')->result_array();
    }

    public function get_teachers() {
        return $this->db->order_by('name')->get('teachers')->result_array();
    }

    public function get_past_assessments($filters = []) {
        $this->db->select('a.*, t.name as teacher_name, s.name as subject_name, g.name as grade_name')
                 ->from('assessments a')
                 ->join('teachers t', 'a.teacher_id = t.id')
                 ->join('subjects s', 'a.subject_id = s.id')
                 ->join('grades g', 'a.grade_id = g.id');
        
        if (!empty($filters['title'])) {
            $this->db->like('a.title', $filters['title']);
        }
        if (!empty($filters['subject'])) {
            $this->db->where('a.subject_id', $filters['subject']);
        }
        if (!empty($filters['grade'])) {
            $this->db->where('a.grade_id', $filters['grade']);
        }
        if (!empty($filters['teacher'])) {
            $this->db->where('a.teacher_id', $filters['teacher']);
        }
        if (!empty($filters['type'])) {
            $this->db->where('a.type', $filters['type']);
        }
        if (!empty($filters['date_from'])) {
            $this->db->where('a.created_at >=', $filters['date_from'] . ' 00:00:00');
        }
        if (!empty($filters['date_to'])) {
            $this->db->where('a.created_at <=', $filters['date_to'] . ' 23:59:59');
        }
        
        return $this->db->order_by('a.created_at', 'DESC')->get()->result_array();
    }

    public function get_assessment($id) {
        return $this->db->select('a.*, t.name as teacher_name, s.name as subject_name, g.name as grade_name')
                        ->from('assessments a')
                        ->join('teachers t', 'a.teacher_id = t.id')
                        ->join('subjects s', 'a.subject_id = s.id')
                        ->join('grades g', 'a.grade_id = g.id')
                        ->where('a.id', $id)
                        ->get()
                        ->row_array();
    }

    public function get_assessment_questions($id) {
        $questions = $this->db->select('q.*, aq.order_num')
                             ->from('assessment_questions aq')
                             ->join('questions q', 'q.id = aq.question_id')
                             ->where('aq.assessment_id', $id)
                             ->order_by('aq.order_num')
                             ->get()
                             ->result_array();
        
        // Get options for MCQ questions
        foreach ($questions as &$q) {
            if ($q['question_type'] === 'mcq') {
                $q['options'] = $this->db->where('question_id', $q['id'])
                                        ->order_by('order_num')
                                        ->get('question_options')
                                        ->result_array();
            }
        }
        
        return $questions;
    }

    public function save_assessment($params, $questions) {
        $this->db->trans_start();
        
        // Insert assessment
        $assessmentData = [
            'title' => $params['title'],
            'subject_id' => $params['subject_id'],
            'grade_id' => $params['grade_id'],
            'teacher_id' => $params['teacher_id'],
            'type' => $params['type'],
            'created_at' => date('Y-m-d H:i:s')
        ];
        $this->db->insert('assessments', $assessmentData);
        $assessmentId = $this->db->insert_id();
        
        // Insert questions
        foreach ($questions as $index => $q) {
            // Check if question exists
            $existingQuestion = $this->db->select('id')
                ->where('question_text', $q['text'])
                ->where('subject_id', $params['subject_id'])
                ->where('grade_id', $params['grade_id'])
                ->limit(1)
                ->get('questions')
                ->row();
            
            if ($existingQuestion) {
                $questionId = $existingQuestion->id;
            } else {
                // Insert new question
                $questionData = [
                    'question_text' => $q['text'],
                    'question_type' => $q['type'],
                    'difficulty' => $q['difficulty'],
                    'subject_id' => $params['subject_id'],
                    'grade_id' => $params['grade_id'],
                    'created_by' => $params['teacher_id'],
                    'is_ai_generated' => $q['is_ai_generated'] ?? 0,
                    'created_at' => date('Y-m-d H:i:s')
                ];
                $this->db->insert('questions', $questionData);
                $questionId = $this->db->insert_id();
                
                // Insert options for MCQ
                if ($q['type'] === 'mcq' && !empty($q['options'])) {
                    foreach ($q['options'] as $i => $option) {
                        $optionData = [
                            'question_id' => $questionId,
                            'option_text' => $option,
                            'is_correct' => ($i === ($q['correct_option'] ?? 0)) ? 1 : 0,
                            'order_num' => $i
                        ];
                        $this->db->insert('question_options', $optionData);
                    }
                }
            }
            
            // Map question to assessment
            $assessmentQuestionData = [
                'assessment_id' => $assessmentId,
                'question_id' => $questionId,
                'order_num' => $index + 1
            ];
            $this->db->insert('assessment_questions', $assessmentQuestionData);
        }
        
        $this->db->trans_complete();
        
        if ($this->db->trans_status() === FALSE) {
            throw new Exception("Database transaction failed");
        }
        
        return $assessmentId;
    }

    public function download_assessment($params, $questions) {
        // Get teacher, subject, and grade names
        $teacher = $this->db->select('name')->where('id', $params['teacher_id'])->get('teachers')->row();
        $subject = $this->db->select('name')->where('id', $params['subject_id'])->get('subjects')->row();
        $grade = $this->db->select('name')->where('id', $params['grade_id'])->get('grades')->row();
        
        $typeLabels = [
            'mcq' => 'Multiple Choice',
            'short' => 'Short Answer',
            'long' => 'Long Answer'
        ];
        
        $assessmentType = $params['type'] === 'homework' ? 'Homework Assignment' : 'Test';

        $html = '<!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>' . htmlspecialchars($params['title']) . '</title>
            <style>
                body { font-family: Arial; margin: 2cm; }
                .header { text-align: center; margin-bottom: 30px; }
                .title { font-size: 24px; font-weight: bold; }
                .subtitle { font-size: 18px; margin-top: 10px; }
                .info { margin-top: 15px; font-size: 14px; }
                .question { margin-bottom: 25px; page-break-inside: avoid; }
                .question-number { font-weight: bold; }
                .options { margin-left: 20px; margin-top: 5px; }
                .option { margin-bottom: 5px; }
                .answer-space { margin-top: 15px; min-height: 30px; border-bottom: 1px solid #000; }
                .footer { margin-top: 50px; font-size: 14px; text-align: center; }
                .question-type { font-style: italic; color: #555; }
            </style>
        </head>
        <body>
            <div class="header">
                <div class="title">' . htmlspecialchars($params['title']) . '</div>
                <div class="subtitle">' . htmlspecialchars($subject->name) . ' - ' . htmlspecialchars($grade->name) . '</div>
                <div class="info">
                    Teacher: ' . htmlspecialchars($teacher->name) . ' | 
                    Type: ' . $assessmentType . ' | 
                    Date: ' . date('F j, Y') . '
                </div>
            </div>';

        foreach ($questions as $q) {
            $html .= '
            <div class="question">
                <span class="question-number">' . $q['number'] . '.</span>
                <span class="question-text">' . htmlspecialchars($q['text']) . '</span>
                <div class="question-type">[' . $typeLabels[$q['type']] . ' - ' . ucfirst($q['difficulty']) . ']</div>';

            if ($q['type'] === 'mcq' && !empty($q['options'])) {
                $html .= '<div class="options">';
                foreach ($q['options'] as $i => $opt) {
                    $html .= '<div class="option">' . chr(65 + $i) . ') ' . htmlspecialchars($opt) . '</div>';
                }
                $html .= '</div>';
            }

            $html .= '<div class="answer-space"></div></div>';
        }

        $html .= '
            <div class="footer">
                <p>End of ' . $assessmentType . '</p>
            </div>
        </body>
        </html>';

        header('Content-Type: application/vnd.ms-word');
        header('Content-Disposition: attachment; filename="' . htmlspecialchars($params['title']) . '_' . date('Y-m-d') . '.doc"');
        echo $html;
        exit;
    }
}