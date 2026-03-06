<?php 
// Hàm xử lí
require "lib/template.php";

// Dữ liệu
require "data/news.php";
require "data/products.php";

// Xử lí điều hướng
get_header();

$page = isset($_GET['page']) ? $_GET['page'] : 'home';
$path = "pages/$page.php";

if(file_exists($path)){
    require $path;
}else{
    echo "Đường dẫn không tồn tại";
}

get_footer();
?>

