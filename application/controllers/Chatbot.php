<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Chatbot extends CI_Controller
{

    public function get_response()
    {
        // Disable opcache to ensure latest code runs
        ini_set('opcache.enable', 0);
        if (function_exists('opcache_reset')) {
            opcache_reset();
        }

        // Retrieve posted data using CodeIgniter helper
        $rawInput = $this->input->raw_input_stream;
        // Fallback to php://input if raw_input_stream is empty
        if ($rawInput === false || $rawInput === null) {
            $rawInput = file_get_contents('php://input');
        }
        $rawInput = trim($rawInput);
        // Log raw input for debugging
        $logFile = APPPATH . 'logs/chatbot_debug.log';
        error_log("\n--- Raw input (raw): " . $rawInput . "\n", 3, $logFile);
        // Remove UTF-8 BOM if present
        if (substr($rawInput, 0, 3) === "\xEF\xBB\xBF") {
            $rawInput = substr($rawInput, 3);
        }
        // Remove non-printable control characters (including null bytes)
        $rawInput = preg_replace('/[\x00-\x1F\x7F]/', '', $rawInput);
        // Remove any backslashes added by magic quotes (multiple passes)
        while (strpos($rawInput, "\\") !== false) {
            $rawInput = stripslashes($rawInput);
        }
        // Additionally strip all remaining backslashes
        $rawInput = str_replace('\\', '', $rawInput);
        // Log sanitized raw input
        error_log("\n--- Raw input (sanitized): " . $rawInput . "\n", 3, $logFile);
        // Decode JSON payload
        $jsonData = json_decode($rawInput, true);
        // If payload was double-encoded (string containing JSON), decode again
        if (is_string($jsonData)) {
            $jsonData = json_decode($jsonData, true);
        }
        $rawInput = preg_replace('/\{\s+/', '{', $rawInput);
        $rawInput = preg_replace('/\s+\}/', '}', $rawInput);
        $rawInput = preg_replace('/,\s+/', ',', $rawInput);
        $rawInput = preg_replace('/\s+:/', ':', $rawInput);
        $rawInput = preg_replace('/:\s+/', ':', $rawInput);
        $rawInput = preg_replace('/\s+"/', '"', $rawInput);
        $rawInput = preg_replace('/"\s+/', '"', $rawInput);

        // Duplicate JSON handling removed – original decoding performed above
        // Final error handling
        if (json_last_error() !== JSON_ERROR_NONE) {
            $err = json_last_error_msg();
            error_log("--- JSON decode error after cleaning: $err\n", 3, $logFile);
            die(json_encode(['error' => 'Invalid JSON payload', 'details' => $err]));
        }
        error_log("--- JSON decode: " . print_r($jsonData, true) . "\n", 3, $logFile);
        // Support both JSON body and traditional form POST
        $question = $jsonData['question'] ?? $this->input->post('question');
        $student_id = $jsonData['student_id'] ?? $this->input->post('student_id');

        if (empty($question)) {
            die(json_encode(['error' => 'Question not provided']));
        }

        // Load OpenAI configuration
        $this->config->load('openai');
        
        // Detection logic: decide if the question is about school data or general query
        $category = $this->detect_category($question);
        
        if ($category !== 'general') {
            $this->load->model('School_data_model');
            $answer = $this->School_data_model->get_answer($question, $category, $student_id);
            die(json_encode(['response' => $answer]));
        }

        // For any general question, call OpenAI.
        $this->config->load('openai');
        $apiKey = $this->config->item('openai_api_key');
        $model = $this->config->item('openai_model');

        if (!empty($apiKey)) {
            $payload = [
                'model' => $model,
                'messages' => [
                    ['role' => 'system', 'content' => 'You are a helpful school assistant that provides clear, accurate explanations for all academic subjects. For math and science questions, include relevant formulas when applicable. For literature questions, provide analysis and context. For history questions, give accurate dates and explanations. Always format your responses with proper spacing and clarity.'],
                    ['role' => 'user', 'content' => $question]
                ],
                'temperature' => 0.7
            ];

            $options = [
                'http' => [
                    'header'  => "Content-type: application/json\r\nAuthorization: Bearer {$apiKey}\r\n",
                    'method'  => 'POST',
                    'content' => json_encode($payload),
                    'ignore_errors' => true
                ]
            ];
            $context  = stream_context_create($options);
            $response = @file_get_contents('https://api.openai.com/v1/chat/completions', false, $context);
            $http_response_header = $http_response_header ?? [];
            $http = 0;
            if (!empty($http_response_header)) {
                preg_match('{HTTP\/\S*\s(\d{3})}', $http_response_header[0], $match);
                $http = $match[1] ?? 0;
            }

            if ($http == 200 && $response) {
                $data = json_decode($response, true);
                $answer = $data['choices'][0]['message']['content'] ?? null;
                if ($answer) {
                    die(json_encode(['response' => $answer]));
                }
            } else {
                error_log("OpenAI API Error: HTTP $http, Response: $response\n", 3, $logFile);
            }
        }

        $fallback = 'I’m sorry, I can only provide information that is stored in the school database. Please ask a question about fees, attendance, grades, timetables, or subjects.';
        die(json_encode(['response' => $fallback]));
    }

    /**
     * Detect the likely data category from the user's question.
     * Simple keyword based detection – extend as needed.
     */
    private function detect_category(string $question): string
    {
        $q = strtolower($question);
        if (strpos($q, 'fee') !== false || strpos($q, 'payment') !== false) return 'fee';
        if (strpos($q, 'attendance') !== false) return 'attendance';
        if (strpos($q, 'grade') !== false || strpos($q, 'mark') !== false) return 'grade';
        if (strpos($q, 'timetable') !== false || strpos($q, 'schedule') !== false) return 'timetable';
        if (strpos($q, 'subject') !== false) return 'subject';
        return 'general';
    }
}

