<?php
session_start();
// unset($_SESSION['cart']['prod']);
// dữ liệu
require "data/pages.php";
require "data/products.php";

// hàm xử lí chức năng
require "lib/template.php";
require "lib/array.php";
require "lib/page.php";
require "lib/product.php";
require "lib/count.php";
require "lib/currency.php";
require "lib/cart.php";
require "lib/redirect.php";

// Xử lí điều hướng
$mod = isset($_GET['mod']) ? $_GET['mod'] : "home";
$act = isset($_GET['act']) ? $_GET['act'] : "main";

$path = "module/$mod/$act.php";

if(file_exists($path)) require $path;