<?php
session_start();

// Hàm xử lí chức năng
require 'lib/array.php';
require 'lib/template.php';
require 'lib/form-check.php';
require 'lib/user.php';
require 'lib/redirect.php';

// Data
require 'data/users.php';

$page = isset($_GET['page']) ? $_GET['page'] : 'home';
$path = "page/$page.php";

// Kiểm tra login
if (!isset($_COOKIE['user_login']) && $page != 'login') {
    redirect_to('login');
}

// Điều hướng website
if (file_exists($path)) require $path;
