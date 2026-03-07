<?php
session_start();
// unset($_SESSION['user']);

// Cấu hình đường dẫn thư mục

$config['base_url'] = "http://localhost/UNITOP/back_end/php/lesson/a-mvc-user-higher/";
$config['default_module'] = 'home';
$config['default_controller'] = 'index';
$config['default_action'] = 'index';