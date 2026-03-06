<?php require "lib/template.php" ?>

<?php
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

