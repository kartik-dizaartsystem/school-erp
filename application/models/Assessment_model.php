<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Assessment_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->model('Testgenerator_model');
    }

    /**
     * Generate AI questions using Testgenerator_model
     */
    public function generate_ai_questions($params) {
        // Prepare topics with counts
        $topicsWithCounts = [];
        if (!empty($params['topics']) && !empty($params['topic_counts'])) {
            foreach ($params['topics'] as $index => $topic) {
                if (!empty($topic) && isset($params['topic_counts'][$index])) {
                    $topicsWithCounts[$topic] = (int)$params['topic_counts'][$index];
                }
            }
        }
        
        // Get subject and grade names
        $subject = $this->db->select('name')->where('id', $params['subject_id'])->get('subjects')->row();
        $grade = $this->db->select('name')->where('id', $params['grade_id'])->get('grades')->row();
        
        // Prepare params for AI generation
        $aiParams = [
            'subject' => $subject ? $subject->name : 'General',
            'grade' => $grade ? $grade->name : 'General',
            'difficulty' => $params['difficulty'] ?? 'medium',
            'title' => $params['title'] ?? 'Assessment'
        ];
        
        // Generate questions
        $questions = $this->Testgenerator_model->generate_ai_questions($aiParams, $topicsWithCounts);
        
        // Add is_ai_generated flag and ensure all required fields
        foreach ($questions as &$q) {
            $q['is_ai_generated'] = true;
            if (empty($q['difficulty'])) {
                $q['difficulty'] = $params['difficulty'] ?? 'medium';
            }
            if (empty($q['type'])) {
                $q['type'] = 'short';
            }
            if (!isset($q['options'])) {
                $q['options'] = [];
            }
            if (!isset($q['correct_option'])) {
                $q['correct_option'] = 0;
            }
        }
        
        return $questions;
    }

    /**
     * Save assessment with selected questions (both AI and manual)
     */
    public function save_assessment($params, $auto_questions, $manual_questions, $selected) {
        // Start transaction
        $this->db->trans_start();
        
        try {
            // Validate required parameters
            if (empty($params['teacher_id'])) {
                throw new Exception("Teacher ID is required");
            }
            if (empty($params['subject_id'])) {
                throw new Exception("Subject ID is required");
            }
            if (empty($params['grade_id'])) {
                throw new Exception("Grade ID is required");
            }
            
            // Get teacher name
            $teacher = $this->db->select('name')->where('id', $params['teacher_id'])->get('teachers')->row();
            if (!$teacher) {
                throw new Exception("Teacher not found with ID: " . $params['teacher_id']);
            }
            $teacher_name = $teacher->name;
            
            // Get subject and grade names
            $subject = $this->db->select('name')->where('id', $params['subject_id'])->get('subjects')->row();
            if (!$subject) {
                throw new Exception("Subject not found with ID: " . $params['subject_id']);
            }
            $subject_name = $subject->name;
            
            $grade = $this->db->select('name')->where('id', $params['grade_id'])->get('grades')->row();
            if (!$grade) {
                throw new Exception("Grade not found with ID: " . $params['grade_id']);
            }
            $grade_name = $grade->name;
            
            // Collect all selected questions
            $final_questions = [];
            $question_number = 1;
            
            // Process auto (AI-generated) questions
            if (!empty($auto_questions)) {
                foreach ($auto_questions as $index => $q) {
                    $question_id = 'auto_' . $index;
                    if (in_array($question_id, $selected)) {
                        // Validate question data
                        if (empty($q['text']) || trim($q['text']) === '') {
                            continue; // Skip empty questions
                        }
                        
                        $q['number'] = $question_number++;
                        $q['is_ai_generated'] = true;
                        // Ensure type is set
                        if (!isset($q['type']) || empty($q['type'])) {
                            $q['type'] = 'short';
                        }
                        // Ensure difficulty is set
                        if (!isset($q['difficulty']) || empty($q['difficulty'])) {
                            $q['difficulty'] = $params['difficulty'] ?? 'medium';
                        }
                        $final_questions[] = $q;
                    }
                }
            }
            
            // Process manual questions
            if (!empty($manual_questions)) {
                foreach ($manual_questions as $index => $q) {
                    $question_id = 'manual_' . $index;
                    if (in_array($question_id, $selected)) {
                        // Validate question data
                        if (empty($q['text']) || trim($q['text']) === '') {
                            continue; // Skip empty questions
                        }
                        
                        $q['number'] = $question_number++;
                        $q['is_ai_generated'] = false;
                        // Ensure manual questions have all required fields
                        if (!isset($q['type']) || empty($q['type'])) {
                            $q['type'] = 'short'; // Default to short if type is not set
                        }
                        if (!isset($q['options'])) {
                            $q['options'] = [];
                        }
                        if (!isset($q['correct_option'])) {
                            $q['correct_option'] = 0;
                        }
                        if (!isset($q['difficulty']) || empty($q['difficulty'])) {
                            $q['difficulty'] = 'medium';
                        }
                        $final_questions[] = $q;
                    }
                }
            }
            
            if (empty($final_questions)) {
                // Debug information
                error_log("Assessment Save Debug - Selected: " . print_r($selected, true));
                error_log("Assessment Save Debug - Auto Questions Count: " . count($auto_questions));
                error_log("Assessment Save Debug - Manual Questions Count: " . count($manual_questions));
                error_log("Assessment Save Debug - Final Questions Count: " . count($final_questions));
                throw new Exception("No valid questions selected for saving. Selected: " . implode(', ', $selected) . ". Please select at least one question.");
            }
            
            // Save questions to ai_questions table and collect question IDs
            $question_ids = [];
            $assessment_title = !empty($params['title']) ? trim($params['title']) : 'Untitled Assessment';
            $assessment_type = $params['type'] ?? 'test';
            $difficulty = $params['difficulty'] ?? 'medium';
            
            // Validate assessment type
            if (!in_array($assessment_type, ['test', 'homework'])) {
                $assessment_type = 'test';
            }
            
            // Validate difficulty
            if (!in_array($difficulty, ['easy', 'medium', 'hard'])) {
                $difficulty = 'medium';
            }
            
            foreach ($final_questions as $index => $q) {
                // Map question type to database enum values
                // Database only supports: 'mcq', 'short', 'long'
                // Map 'very_short' and 'mixed' to 'short'
                $db_question_type = $q['type'];
                if ($db_question_type === 'very_short' || $db_question_type === 'mixed') {
                    $db_question_type = 'short';
                }
                // Ensure type is valid
                if (!in_array($db_question_type, ['mcq', 'short', 'long'])) {
                    $db_question_type = 'short';
                }
                
                // Ensure difficulty is valid enum value
                $db_difficulty = $q['difficulty'];
                if (!in_array($db_difficulty, ['easy', 'medium', 'hard'])) {
                    $db_difficulty = 'medium';
                }
                
                // Prepare options as JSON string for ai_questions table
                $options_json = NULL;
                if ($db_question_type === 'mcq' && !empty($q['options']) && is_array($q['options'])) {
                    $options_json = json_encode($q['options']);
                }
                
                // Validate question text
                $question_text = trim($q['text']);
                if (empty($question_text)) {
                    error_log("Skipping question at index $index: empty question text");
                    continue;
                }
                
                // Insert question into ai_questions table
                $question_data = [
                    'title' => $assessment_title,
                    'subject' => $subject_name,
                    'grade' => $grade_name,
                    'question_text' => $question_text,
                    'question_type' => $db_question_type,
                    'difficulty' => $db_difficulty,
                    'options' => $options_json,
                    'correct_option' => ($db_question_type === 'mcq' && isset($q['correct_option']) && $q['correct_option'] !== '') ? (int)$q['correct_option'] : NULL,
                    'teacher_name' => $teacher_name,
                    'teacher_id' => (int)$params['teacher_id'],
                    'is_ai_generated' => $q['is_ai_generated'] ? 1 : 0,
                    'assessment_type' => $assessment_type,
                    'topics' => isset($params['topics']) && !empty($params['topics']) ? json_encode($params['topics']) : NULL,
                    'created_at' => date('Y-m-d H:i:s')
                ];
                
                // Insert question
                $insert_result = $this->db->insert('ai_questions', $question_data);
                
                // Check for database errors
                if (!$insert_result) {
                    $error = $this->db->error();
                    $error_message = isset($error['message']) ? $error['message'] : 'Unknown database error';
                    error_log("Database error inserting question: " . print_r($error, true));
                    error_log("Question data: " . print_r($question_data, true));
                    throw new Exception("Failed to insert question into database: " . $error_message);
                }
                
                $question_id = $this->db->insert_id();
                
                // Validate that we got a valid insert ID
                if (empty($question_id) || $question_id <= 0) {
                    $error = $this->db->error();
                    $error_message = isset($error['message']) ? $error['message'] : 'Failed to get insert ID';
                    error_log("Failed to get insert ID for question. Error: " . print_r($error, true));
                    error_log("Question data: " . print_r($question_data, true));
                    throw new Exception("Failed to get insert ID for question: " . $error_message . ". Please check if ai_questions table has AUTO_INCREMENT enabled.");
                }
                
                $question_ids[] = $question_id;
            }
            
            if (empty($question_ids)) {
                throw new Exception("Failed to save any questions to database. Please check database connection and table structure.");
            }
            
            // Prepare assessment data for ai_assessments table
            $assessment_data = [
                'title' => $assessment_title,
                'subject' => $subject_name,
                'grade' => $grade_name,
                'teacher_id' => (int)$params['teacher_id'],
                'teacher_name' => $teacher_name,
                'assessment_type' => $assessment_type,
                'difficulty' => $difficulty,
                'question_ids' => implode(',', $question_ids), // Comma-separated question IDs
                'topics' => isset($params['topics']) && !empty($params['topics']) ? json_encode($params['topics']) : NULL,
                'created_at' => date('Y-m-d H:i:s')
            ];
            
            // Log assessment data before insert
            error_log("Attempting to insert assessment with data: " . print_r($assessment_data, true));
            
            // Insert assessment into ai_assessments table
            $insert_result = $this->db->insert('ai_assessments', $assessment_data);
            
            // Check for database errors immediately
            $db_error = $this->db->error();
            if (!empty($db_error['code']) || !empty($db_error['message'])) {
                error_log("Database error after insert attempt: " . print_r($db_error, true));
            }
            
            if (!$insert_result) {
                $error = $this->db->error();
                $error_message = isset($error['message']) ? $error['message'] : 'Unknown database error';
                $error_code = isset($error['code']) ? $error['code'] : 'N/A';
                error_log("Database insert FAILED. Error Code: $error_code, Message: " . $error_message);
                error_log("Assessment data that failed: " . print_r($assessment_data, true));
                throw new Exception("Failed to insert assessment into database. Error Code: $error_code, Message: $error_message");
            }
            
            $assessment_id = $this->db->insert_id();
            error_log("Insert ID returned: $assessment_id");
            
            // Validate that we got a valid insert ID
            if (empty($assessment_id) || $assessment_id <= 0) {
                $error = $this->db->error();
                $error_message = isset($error['message']) ? $error['message'] : 'Failed to get insert ID';
                $error_code = isset($error['code']) ? $error['code'] : 'N/A';
                error_log("CRITICAL: Insert ID is invalid ($assessment_id). Error Code: $error_code, Message: " . $error_message);
                error_log("Assessment data: " . print_r($assessment_data, true));
                
                // Check if AUTO_INCREMENT is enabled
                $check_ai = $this->db->query("SHOW CREATE TABLE ai_assessments");
                if ($check_ai->num_rows() > 0) {
                    $table_info = $check_ai->row_array();
                    $create_table = $table_info['Create Table'];
                    if (strpos($create_table, 'AUTO_INCREMENT') === false) {
                        error_log("PROBLEM IDENTIFIED: ai_assessments table does NOT have AUTO_INCREMENT enabled!");
                        throw new Exception("Database error: The ai_assessments table does not have AUTO_INCREMENT enabled. Please run the fix_assessment_database.php script to fix this issue.");
                    }
                }
                
                throw new Exception("Failed to get insert ID for assessment (got: $assessment_id). Error Code: $error_code, Message: $error_message. Please check if ai_assessments table has AUTO_INCREMENT enabled and run fix_assessment_database.php");
            }
            
            // Log before transaction complete
            error_log("About to complete transaction. Assessment ID: $assessment_id");
            
            // Complete transaction
            $this->db->trans_complete();
            
            // Check transaction status immediately after completion
            $trans_status = $this->db->trans_status();
            error_log("Transaction status after complete: " . ($trans_status ? 'TRUE' : 'FALSE'));
            
            if ($trans_status === FALSE) {
                $error = $this->db->error();
                $error_message = isset($error['message']) ? $error['message'] : 'Transaction failed';
                $error_code = isset($error['code']) ? $error['code'] : 'N/A';
                error_log("TRANSACTION FAILED. Error Code: $error_code, Message: " . $error_message);
                error_log("Assessment ID that failed: $assessment_id");
                
                // Verify if the record actually exists
                $verify = $this->db->query("SELECT id FROM ai_assessments WHERE id = ?", [$assessment_id]);
                if ($verify->num_rows() == 0) {
                    error_log("VERIFICATION FAILED: Assessment with ID $assessment_id does NOT exist in database!");
                } else {
                    error_log("VERIFICATION SUCCESS: Assessment with ID $assessment_id exists in database");
                }
                
                throw new Exception("Database transaction failed. Error Code: $error_code, Message: $error_message. The assessment may not have been saved.");
            }
            
            // Verify the record was actually saved
            $verify = $this->db->query("SELECT id, title FROM ai_assessments WHERE id = ?", [$assessment_id]);
            if ($verify->num_rows() == 0) {
                error_log("CRITICAL WARNING: Assessment ID $assessment_id was returned but record does NOT exist in database!");
                throw new Exception("Assessment was assigned ID $assessment_id but the record was not found in the database. This indicates a transaction rollback occurred.");
            } else {
                $saved_record = $verify->row();
                error_log("VERIFIED: Assessment saved successfully. ID: $assessment_id, Title: " . $saved_record->title);
            }
            
            // Log success
            error_log("Assessment saved successfully with ID: $assessment_id, Questions: " . implode(',', $question_ids));
            
            return $assessment_id;
            
        } catch (Exception $e) {
            // Rollback transaction on error
            $this->db->trans_rollback();
            error_log("Assessment Save Error: " . $e->getMessage());
            error_log("Stack trace: " . $e->getTraceAsString());
            throw $e;
        }
    }

    /**
     * Get past assessments
     */
    public function get_past_assessments() {
        return $this->db->select('a.*')
            ->from('ai_assessments a')
            ->order_by('a.created_at', 'DESC')
            ->get()
            ->result_array();
    }

    /**
     * Search assessments
     */
    public function search_assessments($search_params) {
        $this->db->select('a.*')
            ->from('ai_assessments a');
        
        if (!empty($search_params['title'])) {
            $this->db->like('a.title', $search_params['title']);
        }
        if (!empty($search_params['subject'])) {
            $this->db->like('a.subject', $search_params['subject']);
        }
        if (!empty($search_params['grade'])) {
            $this->db->like('a.grade', $search_params['grade']);
        }
        if (!empty($search_params['teacher_id'])) {
            $this->db->where('a.teacher_id', $search_params['teacher_id']);
        }
        if (!empty($search_params['type'])) {
            $this->db->where('a.assessment_type', $search_params['type']);
        }
        if (!empty($search_params['date_from'])) {
            $this->db->where('a.created_at >=', $search_params['date_from'] . ' 00:00:00');
        }
        if (!empty($search_params['date_to'])) {
            $this->db->where('a.created_at <=', $search_params['date_to'] . ' 23:59:59');
        }
        
        return $this->db->order_by('a.created_at', 'DESC')->get()->result_array();
    }

    /**
     * Download assessment as Word document
     */
    public function download_assessment($params, $auto_questions, $manual_questions, $selected) {
        // Get teacher, subject, and grade names
        $teacher = $this->db->select('name')->where('id', $params['teacher_id'])->get('teachers')->row();
        $subject = $this->db->select('name')->where('id', $params['subject_id'])->get('subjects')->row();
        $grade = $this->db->select('name')->where('id', $params['grade_id'])->get('grades')->row();
        
        $typeLabels = [
            'mcq' => 'Multiple Choice',
            'short' => 'Short Answer',
            'very_short' => 'Very Short Answer', // Kept for backward compatibility
            'long' => 'Long Answer',
            'mixed' => 'Mixed'
        ];
        
        $assessmentType = ($params['type'] ?? 'test') === 'homework' ? 'Homework Assignment' : 'Test';
        
        // Collect selected questions
        $final_questions = [];
        
        // Process auto questions
        if (!empty($auto_questions)) {
            foreach ($auto_questions as $index => $q) {
                $question_id = 'auto_' . $index;
                if (in_array($question_id, $selected)) {
                    $q['is_ai_generated'] = true;
                    $final_questions[] = $q;
                }
            }
        }
        
        // Process manual questions
        if (!empty($manual_questions)) {
            foreach ($manual_questions as $index => $q) {
                $question_id = 'manual_' . $index;
                if (in_array($question_id, $selected)) {
                    $q['is_ai_generated'] = false;
                    if (!isset($q['options'])) {
                        $q['options'] = [];
                    }
                    $final_questions[] = $q;
                }
            }
        }
        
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
                <div class="subtitle">' . htmlspecialchars($subject ? $subject->name : '') . ' - ' . htmlspecialchars($grade ? $grade->name : '') . '</div>
                <div class="info">
                    Teacher: ' . htmlspecialchars($teacher ? $teacher->name : '') . ' | 
                    Type: ' . $assessmentType . ' | 
                    Date: ' . date('F j, Y') . '
                </div>
            </div>';

        foreach ($final_questions as $index => $q) {
            $question_number = $index + 1;
            $type_label = isset($typeLabels[$q['type']]) ? $typeLabels[$q['type']] : ucfirst($q['type']);
            
            $html .= '
            <div class="question">
                <span class="question-number">' . $question_number . '.</span>
                <span class="question-text">' . htmlspecialchars($q['text']) . '</span>
                <div class="question-type">[' . $type_label . ' - ' . ucfirst($q['difficulty'] ?? 'medium') . ']</div>';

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

