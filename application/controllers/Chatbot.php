<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Chatbot extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Load any necessary models, libraries, or helpers here
        $this->load->helper('url');
        $this->load->database();
    }

    public function test() {
        $this->load->library('customlib');
        $this->load->model('setting_model');
        $this->load->model('student_model');
        $student = $this->student_model->get(1);
        echo json_encode($student);
    }

    public function index() {
        // Load the chatbot view
        $this->load->view('chatbot_view');
    }

    public function get_response() {
        // Only allow POST requests
        if ($this->input->server('REQUEST_METHOD') !== 'POST') {
            show_404();
        }

        // Get JSON input
        $input_data = json_decode(file_get_contents('php://input'), true);
        $message = isset($input_data['message']) ? $input_data['message'] : '';
        
        // Generate a response based on the message
        $response = $this->generate_response($message);
        
        // Send JSON response
        $this->output
             ->set_content_type('application/json')
             ->set_output(json_encode(array('response' => $response)));
    }
    
    private function generate_response($message) {
        $msg = strtolower($message);
        
        // Fetch logged-in user profile data
        $this->load->library('customlib');
        if ($this->session->userdata('student')) {
            $student_id = $this->customlib->getStudentSessionUserID();
            if ($student_id) {
                $this->load->model('setting_model');
                $this->load->model('student_model');
                $student = $this->student_model->get($student_id);
                
                // Personalized responses based on profile data
                if (strpos($msg, 'admission') !== false && strpos($msg, 'number') !== false) {
                    return "Your admission number is **" . htmlspecialchars($student['admission_no']) . "**.";
                }
                if (strpos($msg, 'roll') !== false && strpos($msg, 'number') !== false) {
                    return "Your roll number is **" . htmlspecialchars($student['roll_no']) . "**.";
                }
                if (strpos($msg, 'my class') !== false || strpos($msg, 'my section') !== false) {
                    return "You are currently enrolled in **" . htmlspecialchars($student['class']) . " (" . htmlspecialchars($student['section']) . ")**.";
                }
                if (strpos($msg, 'my mobile') !== false || strpos($msg, 'my phone') !== false) {
                    return "Your registered mobile number is **" . htmlspecialchars($student['mobileno']) . "**.";
                }
                if (strpos($msg, 'my email') !== false) {
                    return "Your registered email is **" . htmlspecialchars($student['email']) . "**.";
                }
                if (strpos($msg, 'my address') !== false) {
                    return "Your current address is **" . htmlspecialchars($student['current_address']) . "**.";
                }
            }
        }

        
        // Simple keyword-based logic for school management system
        if (strpos($msg, 'fee') !== false || strpos($msg, 'payment') !== false) {
            return "For fee-related information, please navigate to the **Fees Collection** module in your dashboard.";
        }
        if (strpos($msg, 'exam') !== false || strpos($msg, 'result') !== false) {
            return "You can view exam schedules and results under the **Examinations** section.";
        }
        if (strpos($msg, 'attendance') !== false || strpos($msg, 'absent') !== false) {
            return "To check attendance records, please go to the **Attendance** module.";
        }
        if (strpos($msg, 'syllabus') !== false || strpos($msg, 'curriculum') !== false) {
            return "You can view and download your class syllabus in the **Syllabus Status** module on the left menu.";
        }
        if (strpos($msg, 'timetable') !== false || strpos($msg, 'schedule') !== false) {
            return "Your class schedule is available under the **Class Timetable** section.";
        }
        if (strpos($msg, 'homework') !== false || strpos($msg, 'assignment') !== false) {
            return "Homework and assignments are posted in the **Homework** module. Make sure to check there regularly!";
        }
        if (strpos($msg, 'library') !== false || strpos($msg, 'book') !== false) {
            return "You can search for books and view your issued items in the **Library** section.";
        }
        if (strpos($msg, 'transport') !== false || strpos($msg, 'bus') !== false) {
            return "Transport routes and vehicle details are available in the **Transport** module.";
        }
        if (strpos($msg, 'hostel') !== false || strpos($msg, 'room') !== false) {
            return "Hostel and room allocations can be found in the **Hostel** section.";
        }
        if (strpos($msg, 'profile') !== false || strpos($msg, 'password') !== false) {
            return "You can update your profile or change your password by clicking on your profile icon in the top right corner.";
        }
        if (strpos($msg, 'contact') !== false || strpos($msg, 'admin') !== false) {
            return "If you need further assistance, please contact the school administration office.";
        }
        
        // Default fallback response
        return "I'm still learning, but I understand you said: *" . htmlspecialchars($message) . "*. How else can I assist you with the school system?";
    }
}