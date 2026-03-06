<?php
// db
require "db/connect.php";

// hàm xử lí chức năng
require "lib/template.php";
require "lib/array.php";
require "lib/form-check.php";
require "lib/redirect.php";

// lấy giá trị url
$mod = isset($_GET['mod']) ? $_GET['mod'] : 'home';
$act = isset($_GET['act']) ? $_GET['act'] : 'main';
$path = "module/$mod/$act.php";

// điều hướng
if(file_exists($path)) require $path;

?>
     