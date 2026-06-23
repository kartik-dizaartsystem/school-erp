<?php
define('ENVIRONMENT', 'development');
$_SERVER['REMOTE_ADDR']='127.0.0.1';
$_SERVER['REQUEST_URI'] = '/school/site/login';
$_SERVER['SCRIPT_NAME'] = '/school/index.php';
chdir('c:\\xampp\\htdocs\\school');
require_once 'index.php';
$CI =& get_instance();
$CI->load->model('studentfeemaster_model');
$res = $CI->studentfeemaster_model->getStudentFees(0); // Demo Student session ID
echo json_encode($res, JSON_PRETTY_PRINT);
