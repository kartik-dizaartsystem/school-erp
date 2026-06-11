<?php
define('ENVIRONMENT', 'development');
$_SERVER['REMOTE_ADDR']='127.0.0.1';
$_SERVER['REQUEST_URI'] = '/school/site/login';
$_SERVER['SCRIPT_NAME'] = '/school/index.php';
chdir('c:\\xampp\\htdocs\\school');
require_once 'index.php';
$CI =& get_instance();
$CI->load->model('staff_model');
$res = $CI->staff_model->checkLogin(['email'=>'admin@gmail.com', 'password'=>'123456']);
var_dump($res);
