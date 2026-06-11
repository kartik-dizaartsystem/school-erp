<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

function load_chatbot() {
    $CI =& get_instance();
    
    // Load the chatbot view
    $CI->load->view('includes/chatbot_icon');
}