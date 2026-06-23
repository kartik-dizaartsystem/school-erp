<?php
define('ENVIRONMENT', 'development');
$_SERVER['REMOTE_ADDR']='127.0.0.1';
$_SERVER['REQUEST_URI'] = '/school/site/login';
$_SERVER['SCRIPT_NAME'] = '/school/index.php';
chdir('c:\\xampp\\htdocs\\school');
require_once 'index.php';
$CI =& get_instance();
$CI->load->model('studentfeemaster_model');
// Try to get fees for a dummy student_session_id (e.g. 1)
try {
    $res = $CI->studentfeemaster_model->getStudentFees(1);
    var_dump($res);
} catch (Exception $e) {
    echo $e->getMessage();
}
