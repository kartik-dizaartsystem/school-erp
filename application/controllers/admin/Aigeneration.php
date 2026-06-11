<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Aigeneration extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library(['session', 'form_validation']);
        $this->load->helper(['url', 'form']);
        $this->load->config('ai_question_generator');
        $this->load->model('Aiquestion_model');
    }

    public function index()
    {
        $type = $this->input->get('type') ?? 'test';
        
        // Set default values for params
        $defaultParams = [
            'title' => '',
            'subject' => 'Mathematics',
            'grade' => 'Grade 1',
            'teacher_name' => '',
            'num_questions' => 10,
            'difficulty' => 'medium',
            'question_type' => 'mcq',
            'teacher_id' => $this->session->userdata('user_id') ?? 1,
            'type' => $type
        ];
        
        $sessionParams = $this->session->userdata("aiqg_{$type}_params") ?? [];
        $params = array_merge($defaultParams, $sessionParams);

        // Get both AI and manual questions from session
		$autoQuestions = $this->session->userdata("aiqg_{$type}_auto_questions") ?? [];
		$manualQuestions = $this->session->userdata("aiqg_{$type}_manual_questions") ?? [];
		
		// Combine all questions for display while keeping their original indices
		$allQuestions = [];
		foreach ($autoQuestions as $i => $question) {
			if (is_array($question)) {
				$question['list_key'] = "auto_{$i}";
			} elseif (is_object($question)) {
				$question->list_key = "auto_{$i}";
			}
			$allQuestions[] = $question;
		}
		foreach ($manualQuestions as $i => $question) {
			if (is_array($question)) {
				$question['list_key'] = "manual_{$i}";
			} elseif (is_object($question)) {
				$question->list_key = "manual_{$i}";
			}
			$allQuestions[] = $question;
		}

        $data = [
            'activeTab' => $type,
            'params' => $params,
            'topicsWithCounts' => $this->session->userdata("aiqg_{$type}_topics") ?? [],
            'allQuestions' => $allQuestions,
            'selectedQuestions' => $this->session->userdata("aiqg_{$type}_selected_questions") ?? [],
            'finalQuestions' => []
        ];

        $this->load->view('layout/header');
        $this->load->view('admin/aigeneration/create', $data);
        $this->load->view('layout/footer');
    }

    public function update_selected()
    {
        $type = $this->input->post('type') ?? 'test';
        $selected = $this->input->post('selected_questions') ?: [];
        $this->session->set_userdata("aiqg_{$type}_selected_questions", $selected);
        
        $this->session->set_flashdata('success', 'Selected questions updated');
        redirect("admin/aigeneration?type={$type}");
    }

    public function clear_session()
    {
        $type = $this->input->get('type') ?? 'test';
        $this->session->unset_userdata([
            "aiqg_{$type}_params",
            "aiqg_{$type}_topics",
            "aiqg_{$type}_auto_questions",
            "aiqg_{$type}_manual_questions",
            "aiqg_{$type}_selected_questions"
        ]);
        
        $this->session->set_flashdata('success', 'Session data cleared');
        redirect("admin/aigeneration?type={$type}");
    }

    public function generate()
    {
        $type = $this->input->post('type') ?? 'test';
        
        $this->form_validation->set_rules('title', 'Title', 'required');
        $this->form_validation->set_rules('subject', 'Subject', 'required');
        $this->form_validation->set_rules('grade', 'Grade', 'required');
        $this->form_validation->set_rules('teacher_name', 'Teacher Name', 'required');
        
        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect("admin/aigeneration?type={$type}");
        }

        $params = [
            'title' => $this->input->post('title'),
            'subject' => $this->input->post('subject'),
            'grade' => $this->input->post('grade'),
            'teacher_name' => $this->input->post('teacher_name'),
            'num_questions' => $this->input->post('num_questions') ?? 10,
            'difficulty' => $this->input->post('difficulty') ?? 'medium',
            'question_type' => $this->input->post('question_type') ?? 'mcq',
            'teacher_id' => $this->session->userdata('user_id') ?? 1,
            'type' => $type
        ];

        // Process topics
        $topics = $this->input->post('topics');
        $topic_counts = $this->input->post('topic_counts');
        $topicsWithCounts = [];
        
        foreach ($topics as $i => $topic) {
            $topic = trim($topic);
            $count = (int)($topic_counts[$i] ?? 0);
            if (!empty($topic) && $count > 0) {
                $topicsWithCounts[$topic] = $count;
            }
        }

        if (empty($topicsWithCounts)) {
            $this->session->set_flashdata('error', 'At least one topic is required');
            redirect("admin/aigeneration?type={$type}");
        }

        try {
            $autoQuestions = $this->_generate_ai_questions($params, $topicsWithCounts);
            
            $this->session->set_userdata([
                "aiqg_{$type}_params" => $params,
                "aiqg_{$type}_topics" => $topicsWithCounts,
                "aiqg_{$type}_auto_questions" => $autoQuestions
            ]);
            
            $this->session->unset_userdata("aiqg_{$type}_selected_questions");
            
            $this->session->set_flashdata('success', 'Questions generated successfully');
            redirect("admin/aigeneration?type={$type}");
        } catch (Exception $e) {
            $this->session->set_flashdata('error', $e->getMessage());
            redirect("admin/aigeneration?type={$type}");
        }
    }

    public function add_manual()
    {
        $type = $this->input->post('type') ?? 'test';
        
        $this->form_validation->set_rules('question_text', 'Question Text', 'required');
        
        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect("admin/aigeneration?type={$type}");
        }

        // Get current params or use defaults
        $params = $this->session->userdata("aiqg_{$type}_params") ?? [
            'subject' => 'General',
            'grade' => 'Grade 1',
            'teacher_name' => 'Unknown',
            'type' => $type
        ];

        $question = [
            'text' => $this->input->post('question_text'),
            'type' => 'mcq',
            'difficulty' => $this->input->post('difficulty') ?? 'medium',
            'subject' => $params['subject'],
            'grade' => $params['grade'],
            'teacher_name' => $params['teacher_name'],
            'is_ai_generated' => false,
            'assessment_type' => $type
        ];

        // Process options if provided
        $options = $this->input->post('options') ?: [];
        $validOptions = [];
        $correctOption = null;
        
        foreach ($options as $i => $option) {
            $trimmed = trim($option);
            if (!empty($trimmed)) {
                $validOptions[] = $trimmed;
                if ($this->input->post('correct_option') == $i) {
                    $correctOption = $i;
                }
            }
        }
        
        // Only add options if we have at least one
        if (!empty($validOptions)) {
            $question['options'] = $validOptions;
            $question['correct_option'] = $correctOption ?? 0;
        }

        $manualQuestions = $this->session->userdata("aiqg_{$type}_manual_questions") ?: [];
        $manualQuestions[] = $question;
        
        $this->session->set_userdata("aiqg_{$type}_manual_questions", $manualQuestions);
        $this->session->set_flashdata('success', 'Manual question added successfully');
        redirect("admin/aigeneration?type={$type}");
    }

    public function delete_manual($index)
    {
        $type = $this->input->get('type') ?? 'test';
        $manualQuestions = $this->session->userdata("aiqg_{$type}_manual_questions") ?: [];
        
        if (isset($manualQuestions[$index])) {
            array_splice($manualQuestions, $index, 1);
            $this->session->set_userdata("aiqg_{$type}_manual_questions", $manualQuestions);
            $this->session->set_flashdata('success', 'Question deleted');
        }
        
        redirect("admin/aigeneration?type={$type}");
    }

    public function clear_selected()
    {
        $type = $this->input->get('type') ?? 'test';
        $this->session->unset_userdata("aiqg_{$type}_selected_questions");
        $this->session->set_flashdata('success', 'Selected questions cleared');
        redirect("admin/aigeneration?type={$type}");
    }

    public function save_assessment()
    {
        $type = $this->input->post('type') ?? 'test';
        $selectedQuestions = $this->input->post('selected_questions') ?: [];

        if (empty($selectedQuestions)) {
            $this->session->set_flashdata('error', 'No questions selected');
            redirect("admin/aigeneration?type={$type}");
        }

        // Normalize the selected keys (remove duplicates and invalid entries)
        $selectedQuestions = array_values(array_unique(array_filter($selectedQuestions, static function ($value) {
            return is_string($value) && strpos($value, '_') !== false;
        })));

        if (empty($selectedQuestions)) {
            $this->session->set_flashdata('error', 'No valid questions selected');
            redirect("admin/aigeneration?type={$type}");
        }

        // Get params with default values
        $params = $this->session->userdata("aiqg_{$type}_params") ?: [];
        $autoQuestions = $this->session->userdata("aiqg_{$type}_auto_questions") ?: [];
        $manualQuestions = $this->session->userdata("aiqg_{$type}_manual_questions") ?: [];
        $topicsWithCounts = $this->session->userdata("aiqg_{$type}_topics") ?: [];
        
        // Set default values if not set
        $defaultParams = [
            'title' => 'Untitled Assessment',
            'subject' => 'General',
            'grade' => 'Grade 1',
            'teacher_name' => 'Unknown',
            'teacher_id' => $this->session->userdata('user_id') ?? 1,
            'type' => $type,
            'difficulty' => 'medium'
        ];
        $params = array_merge($defaultParams, $params);
        
        // Build question map using the same keys as the view (auto_0, auto_1, manual_0, etc.)
        $questionMap = [];
        foreach ($autoQuestions as $i => $question) {
            $key = "auto_{$i}";
            if (is_object($question)) {
                $question = (array)$question;
            }
            $questionCopy = $question;
            $questionCopy['is_ai_generated'] = $questionCopy['is_ai_generated'] ?? 1;
            $questionMap[$key] = $questionCopy;
        }
        foreach ($manualQuestions as $i => $question) {
            $key = "manual_{$i}";
            if (is_object($question)) {
                $question = (array)$question;
            }
            $questionCopy = $question;
            $questionCopy['is_ai_generated'] = $questionCopy['is_ai_generated'] ?? 0;
            $questionMap[$key] = $questionCopy;
        }

        $questionIds = [];
        $processedKeys = []; // Track processed keys to prevent duplicates by key, not text

        // Process each selected question exactly once
        foreach ($selectedQuestions as $selectedKey) {
            // Skip if we already processed this exact key
            if (in_array($selectedKey, $processedKeys)) {
                log_message('warning', "Skipping duplicate key: {$selectedKey}");
                continue;
            }
            $processedKeys[] = $selectedKey;

            if (!isset($questionMap[$selectedKey])) {
                log_message('error', "Question key not found in map: {$selectedKey}. Available keys: " . implode(', ', array_keys($questionMap)));
                $this->session->set_flashdata('error', "Question key '{$selectedKey}' not found. Please refresh and try again.");
                redirect("admin/aigeneration?type={$type}");
                return;
            }

            $question = $questionMap[$selectedKey];
            
            // Get question text - try multiple field names
            $questionText = $question['text'] ?? $question['question_text'] ?? '';
            
            // Debug logging
            log_message('debug', "Processing question key: {$selectedKey}, text: " . substr($questionText, 0, 100));

            if (empty($questionText)) {
                log_message('error', 'Skipping question with empty text for key: ' . $selectedKey . '. Question data: ' . json_encode($question));
                $this->session->set_flashdata('error', "Question with key '{$selectedKey}' has no text. Please check your questions.");
                redirect("admin/aigeneration?type={$type}");
                return;
            }

            // If question already has a saved ID, reuse it
            if (!empty($question['question_id']) && $question['question_id'] > 0) {
                $questionIds[] = (int)$question['question_id'];
                log_message('debug', "Reusing existing question ID: {$question['question_id']} for key: {$selectedKey}");
                continue;
            }

            // Prepare options
            $options = $question['options'] ?? null;
            if (is_string($options)) {
                $decoded = json_decode($options, true);
                if (json_last_error() === JSON_ERROR_NONE) {
                    $options = $decoded;
                }
            }

            // Build data array for database insert
            $data = [
                'title' => $params['title'],
                'subject' => $question['subject'] ?? $params['subject'],
                'grade' => $question['grade'] ?? $params['grade'],
                'question_text' => $questionText,
                'question_type' => $question['type'] ?? 'mcq',
                'difficulty' => $question['difficulty'] ?? 'medium',
                'teacher_name' => $params['teacher_name'],
                'teacher_id' => $params['teacher_id'],
                'is_ai_generated' => isset($question['is_ai_generated']) && $question['is_ai_generated'] ? 1 : 0,
                'assessment_type' => $type,
                'topics' => json_encode($topicsWithCounts)
            ];

            // Add options for MCQ questions
            if (is_array($options) && !empty($options)) {
                $cleanedOptions = [];
                $correctOptionIndex = null;
                
                // Process options: strip * markers and find correct answer
                foreach ($options as $index => $option) {
                    $optionText = is_string($option) ? $option : (string)$option;
                    
                    // Check if option starts with * (correct answer marker)
                    if (strpos($optionText, '*') === 0) {
                        $optionText = substr($optionText, 1); // Remove leading *
                        $correctOptionIndex = $index;
                    } elseif (strpos($optionText, '*') !== false) {
                        // Handle * anywhere in the string
                        $optionText = str_replace('*', '', $optionText);
                        if ($correctOptionIndex === null) {
                            $correctOptionIndex = $index;
                        }
                    }
                    
                    $cleanedOptions[] = trim($optionText);
                }
                
                // If we found a * marker, use that index; otherwise use the provided correct_option
                if ($correctOptionIndex !== null) {
                    $data['correct_option'] = $correctOptionIndex;
                } elseif (isset($question['correct_option'])) {
                    $data['correct_option'] = (int)$question['correct_option'];
                } else {
                    $data['correct_option'] = 0; // Default to first option
                }
                
                // Only save options if we have valid cleaned options
                if (!empty($cleanedOptions)) {
                    $data['options'] = json_encode($cleanedOptions);
                }
            }

            // Save question to database
            $questionId = $this->Aiquestion_model->save_question($data);
            
            // Check if save failed or returned invalid ID
            if ($questionId === false || $questionId <= 0) {
                $error = $this->db->error();
                $lastQuery = $this->db->last_query();
                $affectedRows = $this->db->affected_rows();
                
                // Build comprehensive error message
                $errorMsg = 'Unknown error';
                $errorDetails = [];
                
                if (!empty($error)) {
                    if (isset($error['message']) && !empty($error['message'])) {
                        $errorMsg = $error['message'];
                    } elseif (isset($error['code'])) {
                        $errorMsg = "Error code: " . $error['code'];
                        if ($error['code'] == 0) {
                            $errorMsg .= " (No error reported, but insert_id returned 0)";
                        }
                    } else {
                        $errorMsg = json_encode($error);
                    }
                }
                
                $errorDetails[] = "Affected rows: " . $affectedRows;
                $errorDetails[] = "Insert ID returned: " . ($questionId === false ? 'false' : $questionId);
                
                log_message('error', "Failed to save question. Key: {$selectedKey}, Query: {$lastQuery}, Error: " . json_encode($error));
                log_message('error', "Question data: " . json_encode($data));
                log_message('error', "Affected rows: {$affectedRows}, Insert ID: " . ($questionId === false ? 'false' : $questionId));
                
                // If affected_rows > 0 but insert_id is 0, the insert might have succeeded
                // but we couldn't get the ID (possibly due to SQL_MODE or table structure)
                if ($affectedRows > 0 && $questionId == 0) {
                    $errorMsg = "Insert may have succeeded, but could not retrieve the question ID. " . $errorMsg;
                    $errorMsg .= "<br><strong>Possible causes:</strong>";
                    $errorMsg .= "<br>- Table 'ai_questions' may not have AUTO_INCREMENT on the 'id' column";
                    $errorMsg .= "<br>- SQL_MODE setting may be interfering";
                    $errorMsg .= "<br>- Please check the database table structure";
                }
                
                $this->session->set_flashdata(
                    'error',
                    'Failed to save question "' . substr($questionText, 0, 50) . '...".<br>'
                    . '<strong>Database Error:</strong> ' . htmlspecialchars($errorMsg) . '<br>'
                    . '<strong>Details:</strong> ' . implode(', ', $errorDetails) . '<br>'
                    . '<strong>SQL Query:</strong><br><small>' . htmlspecialchars($lastQuery) . '</small>'
                );
                redirect("admin/aigeneration?type={$type}");
                return;
            }

            // Store the question ID back in the map and session
            $questionMap[$selectedKey]['question_id'] = $questionId;
            $questionIds[] = $questionId;
            
            log_message('debug', "Saved question ID: {$questionId} for key: {$selectedKey}, text: " . substr($questionText, 0, 50));
        }
        
        if (empty($questionIds)) {
            $this->session->set_flashdata('error', 'No valid questions were saved. Please check your selections.');
            redirect("admin/aigeneration?type={$type}");
        }

        // Remove any zero or invalid IDs
        $questionIds = array_filter($questionIds, function($id) {
            return is_numeric($id) && $id > 0;
        });
        
        if (empty($questionIds)) {
            $this->session->set_flashdata('error', 'No valid question IDs were generated. Please try again.');
            redirect("admin/aigeneration?type={$type}");
        }

        // Persist updated question references to avoid duplicate inserts
        // Update session data with question IDs
        foreach ($questionMap as $key => $question) {
            if (strpos($key, 'auto_') === 0) {
                $idx = (int)substr($key, 5);
                $autoQuestions[$idx] = $question;
            } elseif (strpos($key, 'manual_') === 0) {
                $idx = (int)substr($key, 7);
                $manualQuestions[$idx] = $question;
            }
        }

        $this->session->set_userdata("aiqg_{$type}_auto_questions", $autoQuestions);
        $this->session->set_userdata("aiqg_{$type}_manual_questions", $manualQuestions);
        
        // Save assessment record
        $assessmentData = [
            'title' => $params['title'],
            'subject' => $params['subject'],
            'grade' => $params['grade'],
            'teacher_name' => $params['teacher_name'],
            'teacher_id' => $params['teacher_id'],
            'assessment_type' => $type,
            'difficulty' => $params['difficulty'],
            'question_ids' => implode(',', $questionIds),
            'topics' => json_encode($topicsWithCounts),
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        $this->db->insert('ai_assessments', $assessmentData);
        
        $this->session->set_flashdata('success', 'Assessment saved successfully');
        redirect("admin/aigeneration?type={$type}");
    }

    public function download_assessment($id) {
        $assessment = $this->db->get_where('ai_assessments', ['id' => $id])->row_array();
        if (empty($assessment)) show_404();

        $questions = $this->db->where_in('id', explode(',', $assessment['question_ids']))->get('ai_questions')->result_array();
        
        header('Content-Type: application/vnd.ms-word');
        header('Content-Disposition: attachment; filename="'.preg_replace('/[^a-z0-9]+/', '_', strtolower($assessment['title'])).'.doc"');
        
        echo '<!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <style>
                body { font-family: Arial; margin: 20px; }
                .header { text-align: center; margin-bottom: 30px; }
                .header h1 { margin-bottom: 5px; }
                .header .subtitle { color: #555; }
                .question { margin-bottom: 20px; }
                .question-text { font-weight: bold; margin-bottom: 10px; }
                .options { margin-left: 20px; }
                .option { margin-bottom: 5px; }
                .correct { font-weight: bold; color: green; }
                .meta { font-size: 0.9em; color: #666; margin-top: 5px; }
            </style>
        </head>
        <body>';
        
        echo '<div class="header">
            <h1>'.$assessment['title'].'</h1>
            <div class="subtitle">'.$assessment['subject'].' - '.$assessment['grade'].'</div>
            <div class="subtitle">Teacher: '.$assessment['teacher_name'].'</div>
        </div>';
        
        foreach ($questions as $i => $q) {
            echo '<div class="question">
                <div class="question-text">'.($i+1).'. '.htmlspecialchars($q['question_text']).'</div>';
            
            if ($q['question_type'] === 'mcq' && !empty($q['options'])) {
                $options = json_decode($q['options'], true);
                echo '<div class="options">';
                foreach ($options as $j => $option) {
                    $isCorrect = ($j == $q['correct_option']);
                    echo '<div class="option '.($isCorrect ? 'correct' : '').'">'
                        .chr(65 + $j).'. '.htmlspecialchars($option)
                        .'</div>';
                }
                echo '</div>';
            }
            
            echo '<div class="meta">Difficulty: '.ucfirst($q['difficulty']).'</div>';
            echo '</div>';
        }
        
        echo '</body></html>';
        exit;
    }

    public function search()
    {
        $data = [
            'search_results' => [],
            'search_params' => [
                'title' => '',
                'subject' => '',
                'teacher_name' => '',
                'from_date' => '',
                'to_date' => '',
                'assessment_type' => ''
            ]
        ];
        
        // Get search parameters (from POST or GET)
        $searchParams = [
            'title' => $this->input->post('title') ?: $this->input->get('title') ?: '',
            'subject' => $this->input->post('subject') ?: $this->input->get('subject') ?: '',
            'teacher_name' => $this->input->post('teacher_name') ?: $this->input->get('teacher_name') ?: '',
            'from_date' => $this->input->post('from_date') ?: $this->input->get('from_date') ?: '',
            'to_date' => $this->input->post('to_date') ?: $this->input->get('to_date') ?: '',
            'assessment_type' => $this->input->post('assessment_type') ?: $this->input->get('assessment_type') ?: ''
        ];
        
        $data['search_params'] = $searchParams;
        
        // Always perform search - if no criteria provided, show all assessments
        $data['search_results'] = $this->Aiquestion_model->search_assessments($searchParams);
        
        // Log for debugging
        log_message('debug', 'Search params: ' . json_encode($searchParams));
        log_message('debug', 'Search results count: ' . count($data['search_results']));
        
        $this->load->view('layout/header');
        $this->load->view('admin/aigeneration/search', $data);
        $this->load->view('layout/footer');
    }
    
    public function view_assessment($id)
    {
        $assessment = $this->db->get_where('ai_assessments', ['id' => $id])->row_array();
        
        if (empty($assessment)) {
            show_404();
        }
        
        $questionIds = explode(',', $assessment['question_ids']);
        $questions = $this->db->where_in('id', $questionIds)->get('ai_questions')->result_array();
        
        // Reorder questions to match the original order
        $orderedQuestions = [];
        foreach ($questionIds as $id) {
            foreach ($questions as $q) {
                if ($q['id'] == $id) {
                    $orderedQuestions[] = $q;
                    break;
                }
            }
        }
        
        $data = [
            'assessment' => $assessment,
            'questions' => $orderedQuestions
        ];
        
        $this->load->view('layout/header');
        $this->load->view('admin/aigeneration/view_assessment', $data);
        $this->load->view('layout/footer');
    }

    private function _generate_ai_questions($params, $topicsWithCounts)
    {
        $apiKey = $this->config->item('openai_api_key');
        
        if (empty($apiKey)) {
            throw new Exception("OpenAI API key is not configured");
        }
        
        $client = new \GuzzleHttp\Client();
        $questions = [];
        $totalQuestions = array_sum($topicsWithCounts);
        
        if ($totalQuestions < 1) {
            throw new Exception("Total questions must be at least 1");
        }
        
        // Build dynamic prompt
        $prompt = "Generate $totalQuestions questions. ";
        $prompt .= "Difficulty level: {$params['difficulty']}. Question types: {$params['question_type']}. ";
        $prompt .= "Subject: {$params['subject']}. Grade: {$params['grade']}. ";
        
        foreach ($topicsWithCounts as $topic => $count) {
            if ($count > 0) {
                $prompt .= "Include $count questions about $topic. ";
            }
        }
        
        $prompt .= "\n\nFormat each question as:\nQuestion: [text]\nType: [mcq/short/long]\n";
        $prompt .= "Difficulty: [easy/medium/hard]\nOptions: [for mcq, 4 options separated by |, correct marked with *]\n\n";

        try {
            $response = $client->post('https://api.openai.com/v1/chat/completions', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $apiKey,
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'model' => 'gpt-3.5-turbo',
                    'messages' => [
                        ['role' => 'user', 'content' => $prompt]
                    ],
                    'temperature' => 0.7,
                ],
                'timeout' => 30
            ]);
            
            $result = json_decode($response->getBody(), true);
            $content = $result['choices'][0]['message']['content'] ?? '';
            
            if (empty($content)) {
                throw new Exception("No content received from OpenAI API");
            }
            
            // Parse questions
            $blocks = explode("\n\n", trim($content));
            $currentQuestion = [];
            
            foreach ($blocks as $block) {
                $lines = explode("\n", trim($block));
                $currentQuestion = [];
                
                foreach ($lines as $line) {
                    if (strpos($line, 'Question:') === 0) {
                        $currentQuestion['text'] = trim(substr($line, 9));
                    } elseif (strpos($line, 'Type:') === 0) {
                        $currentQuestion['type'] = strtolower(trim(substr($line, 5)));
                    } elseif (strpos($line, 'Difficulty:') === 0) {
                        $difficulty = strtolower(trim(substr($line, 10)));
                        $difficulty = trim(str_replace(':', '', $difficulty));
                        $currentQuestion['difficulty'] = $difficulty;
                    } elseif (strpos($line, 'Options:') === 0 && isset($currentQuestion['type']) && $currentQuestion['type'] === 'mcq') {
                        $options = explode('|', substr($line, 8));
                        $currentQuestion['options'] = [];
                        $currentQuestion['correct_option'] = 0;
                        
                        foreach ($options as $i => $option) {
                            $option = trim($option);
                            if (strpos($option, '*') === 0) {
                                $option = substr($option, 1);
                                $currentQuestion['correct_option'] = $i;
                            }
                            $currentQuestion['options'][] = $option;
                        }
                    }
                }
                
                if (!empty($currentQuestion['text'])) {
                    // Set defaults
                    if (!isset($currentQuestion['type'])) $currentQuestion['type'] = 'short';
                    if (!isset($currentQuestion['difficulty'])) $currentQuestion['difficulty'] = $params['difficulty'];
                    $currentQuestion['is_ai_generated'] = 1;
                    $currentQuestion['subject'] = $params['subject'];
                    $currentQuestion['grade'] = $params['grade'];
                    $questions[] = $currentQuestion;
                }
            }
            
            return $questions;
        } catch (Exception $e) {
            error_log("OpenAI API Error: " . $e->getMessage());
            throw new Exception("Failed to generate questions: " . $e->getMessage());
        }
    }
}