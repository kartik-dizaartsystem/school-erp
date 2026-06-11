<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Certificate extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library(['session', 'form_validation']);
        $this->load->helper(['url', 'form']);
        $this->load->database();
    }

    public function index()
    {
        $data = [
            'activeTab' => 'certificates',
            'params' => [
                'title' => 'Certificate of Achievement',
                'student_name' => '',
                'achievement' => '',
                'date' => date('Y-m-d'),
                'teacher_id' => $this->session->userdata('teacher_id') ?? 1,
                'template' => 'elegant',
                'signature' => '',
                'custom_message' => ''
            ],
            'pastCertificates' => [],
            'previewImage' => ''
        ];

        // Load any existing session data
        if ($this->session->userdata('cert_params')) {
            $data['params'] = $this->session->userdata('cert_params');
        }
        if ($this->session->userdata('cert_preview')) {
            $data['previewImage'] = $this->session->userdata('cert_preview');
        }

        // Get past certificates for the teacher
        $data['pastCertificates'] = $this->db->where('teacher_id', $data['params']['teacher_id'])
                                             ->order_by('created_at', 'DESC')
                                             ->get('certificates')
                                             ->result_array();

        $this->load->view('layout/header');
        $this->load->view('admin/certificate/index', $data);
        $this->load->view('layout/footer');
    }

    public function generate_preview()
    {
        $this->form_validation->set_rules('student_name', 'Student Name', 'required');
        $this->form_validation->set_rules('achievement', 'Achievement', 'required');
        
        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('admin/certificate');
        }

        $params = [
            'title' => $this->input->post('title'),
            'student_name' => $this->input->post('student_name'),
            'achievement' => $this->input->post('achievement'),
            'date' => $this->input->post('date'),
            'teacher_id' => $this->session->userdata('teacher_id') ?? 1,
            'template' => $this->input->post('template'),
            'signature' => $this->input->post('signature'),
            'custom_message' => $this->input->post('custom_message')
        ];

        // Generate AI message if requested
        if ($this->input->post('generate_ai_message') && empty($params['custom_message'])) {
            $params['custom_message'] = $this->_generate_ai_message($params);
        }

        // Generate preview
        $previewFile = $this->_generate_certificate_preview($params);
        $previewImage = 'data:image/png;base64,' . base64_encode(file_get_contents($previewFile));
        
        // Save to session
        $this->session->set_userdata([
            'cert_params' => $params,
            'cert_preview' => $previewImage
        ]);
        
        redirect('admin/certificate');
    }

    public function save_certificate()
    {
        if (!$this->session->userdata('cert_preview')) {
            $this->session->set_flashdata('error', 'Generate preview first');
            redirect('admin/certificate');
        }

        $params = $this->session->userdata('cert_params');
        $previewImage = $this->session->userdata('cert_preview');
        
        // Save to database
        $this->db->trans_start();
        
        $imageContent = base64_decode(str_replace('data:image/png;base64,', '', $previewImage));
        
        $certificateData = [
            'title' => $params['title'],
            'student_name' => $params['student_name'],
            'achievement' => $params['achievement'],
            'certificate_date' => $params['date'],
            'template' => $params['template'],
            'custom_message' => $params['custom_message'],
            'signature' => $params['signature'],
            'teacher_id' => $params['teacher_id'],
            'certificate_image' => $imageContent,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        $this->db->insert('certificates', $certificateData);
        $certificateId = $this->db->insert_id();
        
        $this->db->trans_complete();
        
        if ($this->db->trans_status() === FALSE) {
            $this->session->set_flashdata('error', 'Failed to save certificate');
        } else {
            $this->session->set_flashdata('success', "Certificate saved successfully with ID: $certificateId");
            $this->session->unset_userdata('cert_preview');
        }
        
        redirect('admin/certificate');
    }

    public function download()
    {
        if (!$this->session->userdata('cert_preview')) {
            $this->session->set_flashdata('error', 'Generate preview first');
            redirect('admin/certificate');
        }

        $params = $this->session->userdata('cert_params');
        $previewImage = $this->session->userdata('cert_preview');
        
        $tempFile = tempnam(sys_get_temp_dir(), 'cert_download_') . '.png';
        file_put_contents($tempFile, base64_decode(str_replace('data:image/png;base64,', '', $previewImage)));
        
        $this->load->library('pdf');
        $pdf = new TCPDF('L', 'mm', 'A4', true, 'UTF-8', false);
        
        $pdf->SetCreator('School Management System');
        $pdf->SetAuthor('Teacher ' . $params['teacher_id']);
        $pdf->SetTitle($params['title'] . ' - ' . $params['student_name']);
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->AddPage();
        $pdf->Image($tempFile, 0, 0, 297, 210, '', '', '', false, 300, '', false, false, 0);
        
        unlink($tempFile);
        
        $pdf->Output($params['title'] . '_' . $params['student_name'] . '.pdf', 'D');
        exit;
    }

    public function view_past($id)
    {
        $certificate = $this->db->where('id', $id)->get('certificates')->row_array();
        
        if ($certificate) {
            $params = [
                'title' => $certificate['title'],
                'student_name' => $certificate['student_name'],
                'achievement' => $certificate['achievement'],
                'date' => $certificate['certificate_date'],
                'teacher_id' => $certificate['teacher_id'],
                'template' => $certificate['template'],
                'signature' => $certificate['signature'],
                'custom_message' => $certificate['custom_message']
            ];
            
            $previewImage = 'data:image/png;base64,' . base64_encode($certificate['certificate_image']);
            
            $this->session->set_userdata([
                'cert_params' => $params,
                'cert_preview' => $previewImage
            ]);
            
            $this->session->set_flashdata('success', "Loaded past certificate for " . $certificate['student_name']);
        } else {
            $this->session->set_flashdata('error', "Certificate not found");
        }
        
        redirect('admin/certificate');
    }

    private function _generate_ai_message($params)
    {
        $this->config->load('ai_question_generator');
        $apiKey = $this->config->item('openai_api_key');
        
        if (empty($apiKey)) {
            throw new Exception("OpenAI API key is not configured");
        }
        
        $client = new \GuzzleHttp\Client();
        
        $prompt = "Generate a personalized certificate message for a student named {$params['student_name']} ";
        $prompt .= "who has achieved: {$params['achievement']}. ";
        $prompt .= "The certificate is for a school setting. ";
        $prompt .= "Make it 2-3 sentences long, professional yet warm. ";
        $prompt .= "Include the achievement details and make it encouraging for future efforts.";
        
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
                    'max_tokens' => 150
                ],
                'timeout' => 30
            ]);
            
            $result = json_decode($response->getBody(), true);
            return $result['choices'][0]['message']['content'] ?? '';
        } catch (Exception $e) {
            error_log("OpenAI API Error: " . $e->getMessage());
            throw new Exception("Failed to generate certificate message: " . $e->getMessage());
        }
    }

    private function _generate_certificate_preview($params)
    {
        $width = 800;
        $height = 600;
        $image = imagecreatetruecolor($width, $height);
        
        // Set background color based on template
        switch ($params['template']) {
            case 'modern':
                $bgColor = imagecolorallocate($image, 240, 240, 240);
                $borderColor = imagecolorallocate($image, 50, 50, 50);
                $textColor = imagecolorallocate($image, 30, 30, 30);
                $accentColor = imagecolorallocate($image, 70, 130, 180);
                break;
            case 'classic':
                $bgColor = imagecolorallocate($image, 255, 253, 245);
                $borderColor = imagecolorallocate($image, 139, 69, 19);
                $textColor = imagecolorallocate($image, 101, 67, 33);
                $accentColor = imagecolorallocate($image, 139, 69, 19);
                break;
            case 'elegant':
            default:
                $bgColor = imagecolorallocate($image, 255, 255, 255);
                $borderColor = imagecolorallocate($image, 220, 220, 220);
                $textColor = imagecolorallocate($image, 50, 50, 50);
                $accentColor = imagecolorallocate($image, 119, 136, 153);
                break;
        }
        
        // Fill background
        imagefill($image, 0, 0, $bgColor);
        
        // Add border
        imagerectangle($image, 10, 10, $width-10, $height-10, $borderColor);
        
        // Add title
        $titleFont = FCPATH . 'assets/fonts/arialbd.ttf';
        $mainFont = FCPATH . 'assets/fonts/arial.ttf';
        
        imagettftext($image, 36, 0, $width/2 - 150, 80, $accentColor, $titleFont, $params['title']);
        
        // Add "This certificate is awarded to"
        imagettftext($image, 18, 0, $width/2 - 120, 150, $textColor, $mainFont, "This certificate is awarded to");
        
        // Add student name
        imagettftext($image, 28, 0, $width/2 - (strlen($params['student_name']) * 7), 200, $accentColor, $titleFont, $params['student_name']);
        
        // Add achievement
        $achievementText = wordwrap("for outstanding achievement in: " . $params['achievement'], 50, "\n");
        $lines = explode("\n", $achievementText);
        $y = 250;
        foreach ($lines as $line) {
            imagettftext($image, 16, 0, $width/2 - (strlen($line) * 5), $y, $textColor, $mainFont, $line);
            $y += 25;
        }
        
        // Add custom message
        if (!empty($params['custom_message'])) {
            $messageText = wordwrap($params['custom_message'], 50, "\n");
            $lines = explode("\n", $messageText);
            $y += 30;
            foreach ($lines as $line) {
                imagettftext($image, 14, 0, $width/2 - (strlen($line) * 4), $y, $textColor, $mainFont, $line);
                $y += 22;
            }
        }
        
        // Add date
        imagettftext($image, 14, 0, $width - 200, $height - 100, $textColor, $mainFont, "Date: " . date('F j, Y', strtotime($params['date'])));
        
        // Add signature line
        imagettftext($image, 14, 0, $width - 250, $height - 60, $textColor, $mainFont, "Authorized by: ___________________");
        if (!empty($params['signature'])) {
            imagettftext($image, 14, 0, $width - 250, $height - 40, $textColor, $mainFont, $params['signature']);
        }
        
        // Add school seal/logo placeholder
        imageellipse($image, 100, $height - 100, 80, 80, $accentColor);
        imagettftext($image, 10, 0, 60, $height - 95, $accentColor, $mainFont, "School Seal");
        
        // Save to temp file
        $tempFile = tempnam(sys_get_temp_dir(), 'cert_preview_') . '.png';
        imagepng($image, $tempFile);
        imagedestroy($image);
        
        return $tempFile;
    }
}