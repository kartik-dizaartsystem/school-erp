<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Certificategenerator extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library(['session', 'form_validation']);
        $this->load->helper(['url', 'form']);
        $this->load->config('ai_question_generator');
    }

    public function index()
    {
        // Set default values for params
        $defaultParams = [
    'title' => 'Certificate of Achievement',
    'recipient_name' => 'John Doe',
    'course_name' => 'Advanced Mathematics',
    'date_issued' => date('Y-m-d'),
    'certificate_id' => 'CERT-' . strtoupper(uniqid()),
    'signature_name' => 'Dr. Smith',
    'signature_title' => 'Director of Education',
    'background_style' => 'style1',
    'border_style' => 'border1',
    'font_style' => 'font1',
    'additional_text' => '' 
];

        $sessionParams = $this->session->userdata('certificate_params') ?? [];
        $params = array_merge($defaultParams, $sessionParams);

        $data = [
            'params' => $params,
            'backgroundStyles' => [
                'style1' => 'Gradient Blue',
                'style2' => 'Parchment',
                'style3' => 'Light Gray',
                'style4' => 'Floral Design'
            ],
            'borderStyles' => [
                'border1' => 'Classic Gold',
                'border2' => 'Modern Black',
                'border3' => 'Ornate Design',
                'border4' => 'Simple Line'
            ],
            'fontStyles' => [
                'font1' => 'Traditional Serif',
                'font2' => 'Modern Sans-serif',
                'font3' => 'Elegant Script',
                'font4' => 'Formal Calligraphy'
            ]
        ];

        $this->load->view('layout/header');
        $this->load->view('admin/certificategenerator/create', $data);
        $this->load->view('layout/footer');
    }

    public function generate()
    {
        $this->form_validation->set_rules('title', 'Certificate Title', 'required');
        $this->form_validation->set_rules('recipient_name', 'Recipient Name', 'required');
        $this->form_validation->set_rules('course_name', 'Course Name', 'required');
        $this->form_validation->set_rules('date_issued', 'Date Issued', 'required');
        
        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('admin/certificategenerator');
        }

        $params = [
            'title' => $this->input->post('title'),
            'recipient_name' => $this->input->post('recipient_name'),
            'course_name' => $this->input->post('course_name'),
            'date_issued' => $this->input->post('date_issued'),
            'certificate_id' => $this->input->post('certificate_id') ?? 'CERT-' . strtoupper(uniqid()),
            'signature_name' => $this->input->post('signature_name'),
            'signature_title' => $this->input->post('signature_title'),
            'background_style' => $this->input->post('background_style'),
            'border_style' => $this->input->post('border_style'),
            'font_style' => $this->input->post('font_style'),
            'additional_text' => $this->input->post('additional_text')
        ];

        $this->session->set_userdata('certificate_params', $params);
        
        // Generate preview
        $this->preview();
    }

    public function preview()
    {
        $params = $this->session->userdata('certificate_params');
        
        if (empty($params)) {
            redirect('admin/certificategenerator');
        }

        $html = $this->_generate_certificate_html($params, true);
        
        $data = [
            'preview_html' => $html,
            'params' => $params
        ];

        $this->load->view('layout/header');
        $this->load->view('admin/certificategenerator/preview', $data);
        $this->load->view('layout/footer');
    }

    public function download($format = 'pdf')
    {
        $params = $this->session->userdata('certificate_params');
        
        if (empty($params)) {
            redirect('admin/certificategenerator');
        }

        $html = $this->_generate_certificate_html($params);
        
        $filename = 'Certificate_' . str_replace(' ', '_', $params['recipient_name']) . '_' . date('Ymd');
        
        if ($format === 'word') {
            header('Content-Type: application/vnd.ms-word');
            header('Content-Disposition: attachment; filename="' . $filename . '.doc"');
            echo $html;
            exit;
        } else {
            // For PDF generation, we'll use Dompdf
            $this->load->library('dompdf_lib');
            
            $this->dompdf_lib->convert_html_to_pdf($html, $filename);
        }
    }

    public function generate_with_ai()
    {
        $this->form_validation->set_rules('recipient_name', 'Recipient Name', 'required');
        $this->form_validation->set_rules('course_name', 'Course Name', 'required');
        
        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('admin/certificategenerator');
        }

        $apiKey = $this->config->item('openai_api_key');
        
        if (empty($apiKey)) {
            $this->session->set_flashdata('error', "OpenAI API key is not configured");
            redirect('admin/certificategenerator');
        }

        try {
            $client = new \GuzzleHttp\Client();
            
            $prompt = "Generate a professional certificate text for a student named " . $this->input->post('recipient_name') . 
         " who has completed a course in " . $this->input->post('course_name') . ". " .
         "The certificate should include:\n" .
         "- A formal title\n" .
         "- Recognition of achievement\n" .
         "- The course name\n" .
         "- The student's name\n" .
         "- A unique certificate ID\n" .
         "- Date of completion\n" .
         "- Signature line with title\n" .
         "- Optional additional text that makes it sound impressive\n\n" .
         "Format the response as JSON with these fields: title, achievement_text, certificate_id, date_issued, signature_name, signature_title, additional_text";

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

            // Try to parse the JSON response
            $aiData = json_decode($content, true);
            
            if (json_last_error() !== JSON_ERROR_NONE) {
                // If not valid JSON, try to extract fields manually
                $aiData = [
                    'title' => 'Certificate of Achievement',
                    'achievement_text' => 'This is to certify that ' . $this->input->post('recipient_name') . 
                                         ' has successfully completed the course in ' . $this->input->post('course_name'),
                    'certificate_id' => 'CERT-' . strtoupper(uniqid()),
                    'date_issued' => date('F j, Y'),
                    'signature_name' => 'Dr. Smith',
                    'signature_title' => 'Director of Education',
                    'additional_text' => 'Awarded with honors for exceptional performance and dedication.'
                ];
            }

            // Merge with user input
            $params = [
                'title' => $aiData['title'] ?? 'Certificate of Achievement',
                'recipient_name' => $this->input->post('recipient_name'),
                'course_name' => $this->input->post('course_name'),
                'date_issued' => $aiData['date_issued'] ?? date('Y-m-d'),
                'certificate_id' => $aiData['certificate_id'] ?? 'CERT-' . strtoupper(uniqid()),
                'signature_name' => $aiData['signature_name'] ?? 'Dr. Smith',
                'signature_title' => $aiData['signature_title'] ?? 'Director of Education',
                'background_style' => $this->input->post('background_style') ?? 'style1',
                'border_style' => $this->input->post('border_style') ?? 'border1',
                'font_style' => $this->input->post('font_style') ?? 'font1',
                'additional_text' => $aiData['additional_text'] ?? ''
            ];

            $this->session->set_userdata('certificate_params', $params);
            $this->session->set_flashdata('success', 'Certificate generated with AI successfully');
            
            redirect('admin/certificategenerator');

        } catch (Exception $e) {
            $this->session->set_flashdata('error', "Failed to generate certificate with AI: " . $e->getMessage());
            redirect('admin/certificategenerator');
        }
    }

    private function _generate_certificate_html($params, $is_preview = false)
    {
        // Define styles based on selections
        $styles = $this->_get_certificate_styles($params);
        
        $html = '<!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>' . htmlspecialchars($params['title']) . '</title>
            <style>
                body { margin: 0; padding: 0; font-family: ' . $styles['font_family'] . '; }
                .certificate-container { 
                    width: 21cm; 
                    height: 29.7cm; 
                    margin: 0 auto; 
                    position: relative;
                    background: ' . $styles['background'] . ';
                    border: ' . $styles['border'] . ';
                    box-sizing: border-box;
                    padding: 2cm;
                    ' . ($is_preview ? 'box-shadow: 0 0 20px rgba(0,0,0,0.1);' : '') . '
                }
                .certificate-border {
                    position: absolute;
                    top: 0;
                    left: 0;
                    right: 0;
                    bottom: 0;
                    border: ' . $styles['inner_border'] . ';
                    margin: 20px;
                    pointer-events: none;
                }
                .certificate-content {
                    height: 100%;
                    display: flex;
                    flex-direction: column;
                    justify-content: center;
                    align-items: center;
                    text-align: center;
                }
                .certificate-title {
                    font-size: 36px;
                    font-weight: bold;
                    margin-bottom: 40px;
                    color: ' . $styles['title_color'] . ';
                    text-transform: uppercase;
                }
                .certificate-text {
                    font-size: 18px;
                    margin: 15px 0;
                    line-height: 1.6;
                }
                .certificate-name {
                    font-size: 28px;
                    font-weight: bold;
                    margin: 30px 0;
                    color: ' . $styles['name_color'] . ';
                }
                .certificate-id {
                    font-size: 16px;
                    margin: 20px 0;
                }
                .signature-block {
                    margin-top: 60px;
                    width: 100%;
                    display: flex;
                    justify-content: flex-end;
                }
                .signature-line {
                    border-top: 1px solid #000;
                    width: 200px;
                    margin-top: 50px;
                }
                .signature-name {
                    font-weight: bold;
                    margin-top: 5px;
                }
                .signature-title {
                    font-style: italic;
                }
                .seal {
                    position: absolute;
                    top: 50px;
                    right: 50px;
                    width: 100px;
                    height: 100px;
                    background: ' . $styles['seal_background'] . ';
                    border-radius: 50%;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    color: ' . $styles['seal_color'] . ';
                    font-weight: bold;
                    border: 2px solid ' . $styles['seal_border'] . ';
                }
                .watermark {
                    position: absolute;
                    opacity: 0.1;
                    font-size: 120px;
                    transform: rotate(-30deg);
                    z-index: 0;
                }
                @media print {
                    body { background: none; }
                    .certificate-container { box-shadow: none; }
                    .no-print { display: none; }
                }
            </style>
        </head>
        <body>
            <div class="certificate-container">
                <div class="certificate-border"></div>
                ' . ($params['background_style'] === 'style4' ? '<div class="watermark">Achievement</div>' : '') . '
                
                <div class="seal">' . substr($params['course_name'], 0, 3) . '</div>
                
                <div class="certificate-content">
                    <div class="certificate-title">' . htmlspecialchars($params['title']) . '</div>
                    
                    <div class="certificate-text">This is to certify that</div>
                    
                    <div class="certificate-name">' . htmlspecialchars($params['recipient_name']) . '</div>
                    
                    <div class="certificate-text">has successfully completed the course</div>
                    
                    <div class="certificate-text" style="font-weight: bold;">' . htmlspecialchars($params['course_name']) . '</div>
                    
                    <div class="certificate-text">with distinction on</div>
                    
                    <div class="certificate-text">' . date('F j, Y', strtotime($params['date_issued'])) . '</div>
                    
                    <div class="certificate-id">Certificate ID: ' . htmlspecialchars($params['certificate_id']) . '</div>
                    
                    ' . (!empty($params['additional_text']) ? 
                       '<div class="certificate-text" style="margin-top: 30px; font-style: italic;">' . 
                       htmlspecialchars($params['additional_text']) . '</div>' : '') . '
                    
                    <div class="signature-block">
                        <div>
                            <div class="signature-line"></div>
                            <div class="signature-name">' . htmlspecialchars($params['signature_name']) . '</div>
                            <div class="signature-title">' . htmlspecialchars($params['signature_title']) . '</div>
                        </div>
                    </div>
                </div>
            </div>
            
            ' . ($is_preview ? '
            <div class="no-print" style="text-align: center; margin: 20px;">
                
                <a href="' . site_url('admin/certificategenerator/download/word') . '" class="btn btn-success">
                    Download as Word
                </a>
                <a href="' . site_url('admin/certificategenerator') . '" class="btn btn-default" style="margin-left: 10px;">
                    Back to Editor
                </a>
            </div>' : '') . '
        </body>
        </html>';

        return $html;
    }

    private function _get_certificate_styles($params)
    {
        $styles = [
            'background' => '',
            'border' => '',
            'inner_border' => '',
            'font_family' => '',
            'title_color' => '',
            'name_color' => '',
            'seal_background' => '',
            'seal_color' => '',
            'seal_border' => ''
        ];

        // Background styles
        switch ($params['background_style']) {
            case 'style1':
                $styles['background'] = 'linear-gradient(to bottom, #e3f2fd, #bbdefb)';
                break;
            case 'style2':
                $styles['background'] = '#fff8e1 url("data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiPgogIDxyZWN0IHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiIGZpbGw9IiNmZmY4ZTEiLz4KICA8cGF0dGVybiBpZD0icGF0dGVybiIgcGF0dGVyblVuaXRzPSJ1c2VyU3BhY2VPblVzZSIgd2lkdGg9IjEwMCIgaGVpZ2h0PSIxMDAiIHBhdHRlcm5UcmFuc2Zvcm09InJvdGF0ZSg0NSkiPgogICAgPHJlY3Qgd2lkdGg9IjUwIiBoZWlnaHQ9IjUwIiBmaWxsPSIjZmZmOGUxIi8+CiAgICA8cmVjdCB3aWR0aD0iNTAiIGhlaWdodD0iNTAiIGZpbGw9IiNmZmZmZmYiIG9wYWNpdHk9IjAuMSIvPgogIDwvcGF0dGVybj4KICA8cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSJ1cmwoI3BhdHRlcm4pIi8+Cjwvc3ZnPg==")';
                break;
            case 'style3':
                $styles['background'] = '#f5f5f5';
                break;
            case 'style4':
                $styles['background'] = '#fff url("data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiPgogIDxyZWN0IHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiIGZpbGw9IiNmZmYiLz4KICA8cGF0dGVybiBpZD0icGF0dGVybiIgcGF0dGVyblVuaXRzPSJ1c2VyU3BhY2VPblVzZSIgd2lkdGg9IjEwMCIgaGVpZ2h0PSIxMDAiPgogICAgPHBhdGggZD0iTTAgMCBMIDEwMCAxMDAgTSAxMDAgMCBMIDAgMTAwIiBzdHJva2U9IiNlZWVlZWUiIHN0cm9rZS13aWR0aD0iMSIvPgogIDwvcGF0dGVybj4KICA8cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSJ1cmwoI3BhdHRlcm4pIiBvcGFjaXR5PSIwLjEiLz4KPC9zdmc+")';
                break;
        }

        // Border styles
        switch ($params['border_style']) {
            case 'border1':
                $styles['border'] = '15px solid #d4af37';
                $styles['inner_border'] = '2px solid #d4af37';
                break;
            case 'border2':
                $styles['border'] = '2px solid #333';
                $styles['inner_border'] = '1px solid #333';
                break;
            case 'border3':
                $styles['border'] = '10px solid transparent';
                $styles['inner_border'] = '2px solid #8b4513';
                break;
            case 'border4':
                $styles['border'] = '1px solid #ccc';
                $styles['inner_border'] = 'none';
                break;
        }

        // Font styles
        switch ($params['font_style']) {
            case 'font1':
                $styles['font_family'] = "'Times New Roman', serif";
                $styles['title_color'] = '#8b4513';
                $styles['name_color'] = '#000';
                break;
            case 'font2':
                $styles['font_family'] = "'Arial', sans-serif";
                $styles['title_color'] = '#333';
                $styles['name_color'] = '#0066cc';
                break;
            case 'font3':
                $styles['font_family'] = "'Brush Script MT', cursive";
                $styles['title_color'] = '#8b4513';
                $styles['name_color'] = '#8b4513';
                break;
            case 'font4':
                $styles['font_family'] = "'Great Vibes', cursive";
                $styles['title_color'] = '#8b4513';
                $styles['name_color'] = '#8b4513';
                break;
        }

        // Seal styles
        switch ($params['background_style']) {
            case 'style1':
                $styles['seal_background'] = '#1565c0';
                $styles['seal_color'] = '#fff';
                $styles['seal_border'] = '#fff';
                break;
            case 'style2':
                $styles['seal_background'] = '#ffc107';
                $styles['seal_color'] = '#8d6e63';
                $styles['seal_border'] = '#8d6e63';
                break;
            default:
                $styles['seal_background'] = '#d32f2f';
                $styles['seal_color'] = '#fff';
                $styles['seal_border'] = '#fff';
        }

        return $styles;
    }
}