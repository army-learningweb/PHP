<?php
// Cấu hình database
require 'config/database.php';

// Xử lý chức năng
require 'lib/array.php';
require 'lib/database.php';
require 'lib/template.php';
require 'lib/form-check.php';
require 'lib/redirect.php';

// Kết nối CSDL
db_connect($database);

// Điều hướng
$mod = isset($_GET['mod']) ? $_GET['mod'] : "home";
$act = isset($_GET['act']) ? $_GET['act'] : "main";
$path = "module/$mod/$act.php";
require $path;
?>