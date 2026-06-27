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
        
        error_log("--- Detected category: " . $category . " for question: " . $question . "\n", 3, $logFile);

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

        $fallback = "I can help you with the following school information:\n\n"
            . "📚 **Subjects** - your enrolled subjects\n"
            . "💰 **Fees** - fee details & payments\n"
            . "📅 **Attendance** - your attendance record\n"
            . "📝 **Homework** - pending assignments\n"
            . "🏫 **Class Info** - your class & section\n"
            . "👨‍🏫 **Teachers** - your class teacher\n"
            . "📊 **Exams** - upcoming exams & results\n"
            . "📋 **Timetable** - class schedule\n"
            . "📢 **Notices** - school announcements\n"
            . "📖 **Library** - issued books\n"
            . "🚌 **Transport** - bus route info\n"
            . "🎉 **Events** - upcoming events\n"
            . "👤 **Profile** - your personal info\n\n"
            . "Try asking something like \"show my homework\" or \"who is my class teacher?\"";
        die(json_encode(['response' => $fallback]));
    }

    /**
     * Detect the likely data category from the user's question.
     * Comprehensive keyword-based detection covering all school data areas.
     */
    private function detect_category(string $question): string
    {
        $q = strtolower($question);

        // --- Fee / Payment ---
        if (preg_match('/\b(fee|fees|payment|tuition|dues|paid|unpaid|balance|deposit|invoice|receipt|billing|bill)\b/', $q)) {
            return 'fee';
        }

        // --- Attendance ---
        if (preg_match('/\b(attendance|absent|present|leave|absent days|present days|how many days)\b/', $q)) {
            // Distinguish "leave application" from attendance
            if (preg_match('/\b(apply.*leave|leave.*apply|leave.*request|leave.*application|leave.*status)\b/', $q)) {
                return 'leave';
            }
            return 'attendance';
        }

        // --- Homework / Assignment ---
        if (preg_match('/\b(homework|home work|assignment|pending work|daily work|submission|submit date|due date)\b/', $q)) {
            return 'homework';
        }

        // --- Exam / Test / Results ---
        if (preg_match('/\b(exam|exams|examination|test|quiz|result|results|marks|score|scorecard|marksheet|pass|fail|grade|grades|report card|rank)\b/', $q)) {
            return 'exam';
        }

        // --- Timetable / Schedule ---
        if (preg_match('/\b(timetable|time table|schedule|class schedule|period|periods|routine|today class|tomorrow class|which period|what period)\b/', $q)) {
            return 'timetable';
        }

        // --- Subject ---
        if (preg_match('/\b(subject|subjects|course|courses|what do i study|what am i studying|how many subject|syllabus|curriculum|lesson)\b/', $q)) {
            return 'subject';
        }

        // --- Teacher / Staff ---
        if (preg_match('/\b(teacher|teachers|class teacher|who teaches|staff|faculty|sir|mam|madam|principal|instructor|teaches me|my teacher)\b/', $q)) {
            return 'teacher';
        }

        // --- Class / Section info ---
        if (preg_match('/\b(my class|which class|what class|class info|section|which section|classmate|class strength|how many student|students in my class|roll number|roll no|admission number|admission no)\b/', $q)) {
            return 'class_info';
        }

        // --- Student Profile ---
        if (preg_match('/\b(my profile|my info|my information|my detail|my details|my name|my email|my phone|my address|my dob|my birthday|date of birth|about me|my data|my record|my admission|personal info|personal detail|father name|mother name|guardian|parent)\b/', $q)) {
            return 'profile';
        }

        // --- Notice / Announcement ---
        if (preg_match('/\b(notice|notices|announcement|announcements|notification|notifications|bulletin|circular|news|update|updates|what\'s new|whats new)\b/', $q)) {
            return 'notice';
        }

        // --- Events ---
        if (preg_match('/\b(event|events|function|celebration|sports day|annual day|activity|activities|upcoming event|school event|calendar)\b/', $q)) {
            return 'event';
        }

        // --- Library / Books ---
        if (preg_match('/\b(library|book|books|issued book|return book|reading|borrow|borrowed|book issue|due return|library card)\b/', $q)) {
            return 'library';
        }

        // --- Transport ---
        if (preg_match('/\b(transport|bus|vehicle|route|driver|bus route|bus number|bus no|pick up|pickup|drop|school bus|van)\b/', $q)) {
            return 'transport';
        }

        // --- Hostel ---
        if (preg_match('/\b(hostel|room|dormitory|boarding|room number|room no|hostel room|hostel fee)\b/', $q)) {
            return 'hostel';
        }

        // --- Leave ---
        if (preg_match('/\b(leave|leave apply|leave application|sick leave|casual leave)\b/', $q)) {
            return 'leave';
        }

        // --- Online Exam ---
        if (preg_match('/\b(online exam|online test|online quiz|mcq|objective)\b/', $q)) {
            return 'online_exam';
        }

        // --- Help ---
        if (preg_match('/\b(help|what can you do|what can i ask|menu|options|features|commands)\b/', $q)) {
            return 'help';
        }

        return 'general';
    }
}
