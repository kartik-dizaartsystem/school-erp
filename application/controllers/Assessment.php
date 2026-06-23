<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Assessment extends CI_Controller {

    public function __construct() {
        parent::__construct();
        error_reporting(E_ALL);
        ini_set('display_errors', 1);
        $this->load->database();
        $this->load->model('setting_model');
        $this->load->model('assessment_model');
        $this->load->model('teacher_model');
        $this->load->model('subject_model');
        $this->load->model('grade_model');
        $this->load->library('session');
        $this->load->helper('url');
    }

    public function index($tab = 'test') {
        // Clear session data when loading fresh
        if (!isset($_GET['keep_session'])) {
            $this->clear_session_data();
        }

        // Get data from models
        $subjects = $this->subject_model->get();
        $grades = $this->grade_model->get();
        $teachers = $this->teacher_model->get();
        
        // Convert to arrays if needed
        if (is_object($subjects)) {
            $subjects = (array)$subjects;
        }
        if (is_object($grades)) {
            $grades = (array)$grades;
        }
        if (is_object($teachers)) {
            $teachers = (array)$teachers;
        }
        
        $data = [
            'active_tab' => $tab,
            'subjects' => is_array($subjects) ? $subjects : [],
            'grades' => is_array($grades) ? $grades : [],
            'teachers' => is_array($teachers) ? $teachers : []
        ];

        // Load past assessments if on that tab
        if ($tab === 'past') {
            $data['past_assessments'] = $this->assessment_model->get_past_assessments();
        }

        $this->load->view('assessment/header');
        $this->load->view('assessment/generator', $data);
        $this->load->view('assessment/footer');
    }

    public function generate() {
        try {
            $post_data = $this->input->post();
            
            // Validate input
            $this->validate_generate_input($post_data);
            
            // Ensure type is set correctly
            if (empty($post_data['type'])) {
                $post_data['type'] = 'test';
            }
            // Validate type
            if (!in_array($post_data['type'], ['test', 'homework'])) {
                $post_data['type'] = 'test';
            }
            
            // Process generation
            $questions = $this->assessment_model->generate_ai_questions($post_data);
            
            // Set session data
            $this->session->set_userdata([
                'params' => $post_data,
                'auto_questions' => $questions,
                'selected_questions' => []
            ]);
            
            // Redirect to the appropriate tab based on type
            $redirect_tab = $post_data['type'];
            redirect('assessment/index/' . $redirect_tab . '?keep_session=1');
        } catch (Exception $e) {
            // Determine which tab to redirect to on error
            $error_tab = !empty($post_data['type']) && in_array($post_data['type'], ['test', 'homework']) 
                ? $post_data['type'] 
                : 'test';
            $this->session->set_flashdata('error', $e->getMessage());
            redirect('assessment/index/' . $error_tab);
        }
    }

    public function add_manual() {
        try {
            $post_data = $this->input->post();
            
            // Validate input
            $this->validate_manual_question($post_data);
            
            // Get existing manual questions
            $manual_questions = $this->session->userdata('manual_questions') ?: [];
            
            // Process options - filter out empty options
            $options = [];
            if (!empty($post_data['options']) && is_array($post_data['options'])) {
                $options = array_filter($post_data['options'], function($opt) {
                    return !empty(trim($opt));
                });
                $options = array_values($options); // Re-index array
            }
            
            // Add new question
            $manual_questions[] = [
                'text' => trim($post_data['question_text']),
                'type' => $post_data['question_type'],
                'difficulty' => $post_data['difficulty'] ?? 'medium',
                'options' => $options,
                'correct_option' => isset($post_data['correct_option']) ? (int)$post_data['correct_option'] : 0
            ];
            
            $this->session->set_userdata('manual_questions', $manual_questions);
            
            // Get the current assessment type from session to redirect to the correct tab
            $params = $this->session->userdata('params');
            $redirect_tab = (!empty($params['type']) && in_array($params['type'], ['test', 'homework'])) 
                ? $params['type'] 
                : 'test';
            
            redirect('assessment/index/' . $redirect_tab . '?keep_session=1');
        } catch (Exception $e) {
            // Get the current assessment type from session to redirect to the correct tab
            $params = $this->session->userdata('params');
            $redirect_tab = (!empty($params['type']) && in_array($params['type'], ['test', 'homework'])) 
                ? $params['type'] 
                : 'test';
            $this->session->set_flashdata('error', $e->getMessage());
            redirect('assessment/index/' . $redirect_tab . '?keep_session=1');
        }
    }

    public function toggle_question() {
        $this->output->set_content_type('application/json');
        
        try {
            $question_id = $this->input->post('question_id');
            $selected = $this->session->userdata('selected_questions') ?: [];
            
            // Remove question if exists, otherwise add it
            if (($key = array_search($question_id, $selected)) !== false) {
                unset($selected[$key]);
            } else {
                $selected[] = $question_id;
            }
            
            // Re-index array
            $selected = array_values($selected);
            $this->session->set_userdata('selected_questions', $selected);
            
            echo json_encode([
                'success' => true,
                'selected' => $selected,
                'selected_count' => count($selected)
            ]);
        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'error' => $e->getMessage()
            ]);
        }
    }

    public function update_selected() {
        $this->output->set_content_type('application/json');
        
        try {
            $selected = $this->input->post('selected_questions');
            
            if (!is_array($selected)) {
                $selected = [];
            }
            
            // Update session
            $this->session->set_userdata('selected_questions', $selected);
            
            echo json_encode([
                'success' => true,
                'selected' => $selected,
                'selected_count' => count($selected)
            ]);
        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'error' => $e->getMessage()
            ]);
        }
    }

    public function save_assessment() {
        try {
            // Get selected questions from POST data first, then fall back to session
            $selected = $this->input->post('selected_questions');
            if (empty($selected)) {
                $selected = $this->session->userdata('selected_questions') ?: [];
            }
            
            // Ensure selected is an array
            if (!is_array($selected)) {
                $selected = [];
            }
            
            // Debug logging
            error_log("Save Assessment - Selected questions: " . print_r($selected, true));
            error_log("Save Assessment - POST data: " . print_r($this->input->post(), true));
            
            if (empty($selected)) {
                $auto_count = count($this->session->userdata('auto_questions') ?: []);
                $manual_count = count($this->session->userdata('manual_questions') ?: []);
                throw new Exception("No questions selected. Please select at least one question before saving. (Available: $auto_count AI, $manual_count Manual)");
            }
            
            // Get questions from session
            $auto_questions = $this->session->userdata('auto_questions') ?: [];
            $manual_questions = $this->session->userdata('manual_questions') ?: [];
            $params = $this->session->userdata('params');
            
            // Debug logging
            error_log("Save Assessment - Auto questions count: " . count($auto_questions));
            error_log("Save Assessment - Manual questions count: " . count($manual_questions));
            error_log("Save Assessment - Params: " . print_r($params, true));
            
            if (empty($params)) {
                throw new Exception("Assessment parameters not found. Please generate or create questions first.");
            }
            
            // Ensure params has required fields
            if (empty($params['title'])) {
                $params['title'] = 'Untitled Assessment';
            }
            if (empty($params['subject_id'])) {
                throw new Exception("Subject is required. Please select a subject.");
            }
            if (empty($params['grade_id'])) {
                throw new Exception("Grade is required. Please select a grade.");
            }
            if (empty($params['teacher_id'])) {
                throw new Exception("Teacher is required. Please select a teacher.");
            }
            if (empty($params['difficulty'])) {
                $params['difficulty'] = 'medium';
            }
            if (empty($params['type'])) {
                $params['type'] = 'test';
            }
            
            // Update session with current selected questions
            $this->session->set_userdata('selected_questions', $selected);
            
            $assessment_id = $this->assessment_model->save_assessment(
                $params,
                $auto_questions,
                $manual_questions,
                $selected
            );
            
            // Get the assessment type before clearing session
            $assessment_type = !empty($params['type']) ? $params['type'] : 'test';
            
            $this->clear_session_data();
            $this->session->set_flashdata('success', "Assessment saved successfully with ID: $assessment_id");
            
            // Redirect to the appropriate tab
            redirect('assessment/index/' . $assessment_type);
        } catch (Exception $e) {
            error_log("Save Assessment Error: " . $e->getMessage());
            error_log("Stack trace: " . $e->getTraceAsString());
            
            // Get the current assessment type from session to redirect to the correct tab
            $params = $this->session->userdata('params');
            $redirect_tab = (!empty($params['type']) && in_array($params['type'], ['test', 'homework'])) 
                ? $params['type'] 
                : 'test';
            
            $this->session->set_flashdata('error', $e->getMessage());
            redirect('assessment/index/' . $redirect_tab . '?keep_session=1');
        }
    }

    public function download() {
        try {
            // Get selected questions from POST data first, then fall back to session
            $selected = $this->input->post('selected_questions');
            if (empty($selected)) {
                $selected = $this->session->userdata('selected_questions') ?: [];
            }
            
            // Ensure selected is an array
            if (!is_array($selected)) {
                $selected = [];
            }
            
            if (empty($selected)) {
                throw new Exception("No questions selected. Please select at least one question before downloading.");
            }
            
            $this->assessment_model->download_assessment(
                $this->session->userdata('params'),
                $this->session->userdata('auto_questions') ?: [],
                $this->session->userdata('manual_questions') ?: [],
                $selected
            );
        } catch (Exception $e) {
            $this->session->set_flashdata('error', $e->getMessage());
            redirect('assessment/index/test?keep_session=1');
        }
    }

    public function search_past() {
        $this->output->set_content_type('application/json');
        
        try {
            $search_params = $this->input->post();
            $results = $this->assessment_model->search_assessments($search_params);
            
            echo json_encode([
                'success' => true,
                'data' => $results
            ]);
        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'error' => $e->getMessage()
            ]);
        }
    }

    private function clear_session_data() {
        $this->session->unset_userdata([
            'params', 
            'auto_questions',
            'manual_questions',
            'selected_questions'
        ]);
    }

    private function validate_generate_input($data) {
        $required = ['title', 'subject_id', 'grade_id', 'teacher_id'];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                throw new Exception(ucfirst(str_replace('_', ' ', $field)) . " is required");
            }
        }
        
        if (empty($data['topics']) || !is_array($data['topics'])) {
            throw new Exception("At least one topic is required");
        }
    }

    private function validate_manual_question($data) {
        if (empty($data['question_text']) || trim($data['question_text']) === '') {
            throw new Exception("Question text is required");
        }
        
        // Validate question type
        $valid_types = ['mcq', 'short', 'very_short', 'long', 'mixed'];
        if (empty($data['question_type']) || !in_array($data['question_type'], $valid_types)) {
            throw new Exception("Invalid question type. Must be one of: MCQ, Short, Long, or Mixed");
        }
        
        // For MCQ, validate options
        if ($data['question_type'] === 'mcq') {
            $options = [];
            if (!empty($data['options']) && is_array($data['options'])) {
                $options = array_filter($data['options'], function($opt) {
                    return !empty(trim($opt));
                });
                $options = array_values($options); // Re-index
            }
            if (count($options) < 2) {
                throw new Exception("MCQ questions require at least 2 options");
            }
            // Validate correct_option is within range
            if (isset($data['correct_option']) && $data['correct_option'] >= count($options)) {
                throw new Exception("Correct option index is out of range");
            }
        } else {
            // For non-MCQ questions, ensure options are empty or not set
            // This is handled in add_manual by filtering empty options
        }
    }
}