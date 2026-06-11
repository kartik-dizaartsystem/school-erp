<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Testgenerator_model extends CI_Model {

    
    public function get_subjects() {
        // Implement based on your database structure
        return ['Math', 'Science', 'English', 'History'];
    }

    public function get_grades() {
        // Implement based on your database structure
        return ['Grade 1', 'Grade 2', 'Grade 3', 'Grade 4', 'Grade 5'];
    }

    public function get_teachers() {
        return $this->db->select('id, name')
                       ->from('staff')
                       ->where('role', 'teacher')
                       ->get()
                       ->result_array();
    }

    public function generate_ai_questions($params, $topicsWithCounts) {
        // Get API key from config instead of .env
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
        
        // Enhanced prompt for better question generation
        $prompt = "Generate $totalQuestions {$params['difficulty']} level questions about {$params['subject']} for {$params['grade']} students. ";
        
        foreach ($topicsWithCounts as $topic => $count) {
            if ($count > 0) {
                $prompt .= "Include $count questions about $topic. ";
            }
        }
        
        $prompt .= "\n\nFor each question, provide:\n";
        $prompt .= "1. The question text\n";
        $prompt .= "2. Question type (mcq, short, long)\n";
        $prompt .= "3. For MCQ: 4 distinct options (comma separated)\n";
        $prompt .= "4. For short/long: expected answer length\n\n";
        $prompt .= "Format example:\n";
        $prompt .= "Question: What is the capital of France?\n";
        $prompt .= "Type: mcq\n";
        $prompt .= "Options: Paris, London, Berlin, Madrid\n";
        $prompt .= "Difficulty: medium\n\n";
        $prompt .= "Question: Explain photosynthesis\n";
        $prompt .= "Type: long\n";
        $prompt .= "Difficulty: hard\n\n";
        $prompt .= "Ensure questions match the specified difficulty level.";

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
                    'max_tokens' => 2000
                ],
                'timeout' => 30
            ]);
            
            $result = json_decode($response->getBody(), true);
            $content = $result['choices'][0]['message']['content'] ?? '';
            
            if (empty($content)) {
                throw new Exception("No content received from OpenAI API");
            }
            
            // Parse the response
            return $this->parse_ai_response($content);
            
        } catch (Exception $e) {
            error_log("OpenAI API Error: " . $e->getMessage());
            throw new Exception("Failed to generate questions: " . $e->getMessage());
        }
    }

    private function parse_ai_response($content) {
        $questions = [];
        $blocks = explode("\n\n", trim($content));
        
        foreach ($blocks as $block) {
            $question = [
                'text' => '',
                'type' => 'short',
                'options' => [],
                'difficulty' => 'medium'
            ];
            
            $lines = explode("\n", trim($block));
            
            foreach ($lines as $line) {
                if (strpos($line, 'Question:') === 0) {
                    $question['text'] = trim(substr($line, 9));
                } elseif (strpos($line, 'Type:') === 0) {
                    $question['type'] = strtolower(trim(substr($line, 5)));
                } elseif (strpos($line, 'Options:') === 0 && $question['type'] === 'mcq') {
                    $options = explode(',', substr($line, 8));
                    $question['options'] = array_map('trim', $options);
                } elseif (strpos($line, 'Difficulty:') === 0) {
                    $question['difficulty'] = strtolower(trim(substr($line, 10)));
                }
            }
            
            if (!empty($question['text'])) {
                $questions[] = $question;
            }
        }
        
        return $questions;
    }

    public function save_test($data) {
        $this->db->trans_start();
        
        // Save test template
        $this->db->insert('test_templates', [
            'subject' => $data['params']['subject'],
            'grade' => $data['params']['grade'],
            'teacher_id' => $data['params']['teacher_id'],
            'difficulty' => $data['params']['difficulty']
        ]);
        
        $testId = $this->db->insert_id();
        
        // Save topics
        foreach ($data['topics'] as $topic => $count) {
            $this->db->insert('test_topics', [
                'test_id' => $testId,
                'topic' => $topic,
                'question_count' => $count
            ]);
        }
        
        // Save questions
        $questionNumber = 1;
        
        foreach ($data['autoQuestions'] as $i => $q) {
            if (in_array("auto_$i", $data['selectedQuestions'])) {
                $this->save_question($testId, $q, $questionNumber++, true);
            }
        }
        
        foreach ($data['manualQuestions'] as $i => $q) {
            if (in_array("manual_$i", $data['selectedQuestions'])) {
                $this->save_question($testId, $q, $questionNumber++, false);
            }
        }
        
        $this->db->trans_complete();
        
        if ($this->db->trans_status() === FALSE) {
            throw new Exception("Failed to save test");
        }
        
        return $testId;
    }

    private function save_question($testId, $questionData, $questionNumber, $isAiGenerated) {
        $this->db->insert('test_questions', [
            'test_id' => $testId,
            'question_text' => $questionData['text'],
            'question_type' => $questionData['type'],
            'difficulty' => $questionData['difficulty'],
            'is_ai_generated' => $isAiGenerated
        ]);
        
        $questionId = $this->db->insert_id();
        
        if ($questionData['type'] === 'mcq' && !empty($questionData['options'])) {
            foreach ($questionData['options'] as $option) {
                $this->db->insert('question_options', [
                    'question_id' => $questionId,
                    'option_text' => $option,
                    'is_correct' => 0 // You'll need to implement correct answer marking
                ]);
            }
        }
    }
}