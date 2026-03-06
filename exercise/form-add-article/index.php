<?php
// Gọi hàm xử lí chức năng
require 'lib/array.php';
require 'lib/template.php';
require 'lib/form-check.php';

// Điều hướng website
get_header();
$page = isset($_GET['page']) ? $_GET['page'] : 'home';
$path = "page/$page.php";

if (file_exists($path)) require $path;

get_footer();
