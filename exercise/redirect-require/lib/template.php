<?php
// Hàm lấy header
function get_header(){
    $path = 'inc/header.php';
    if(file_exists($path)){
        require $path;
    }else{
        echo 'Đường dẫn không tồn tại';
    }
}

// Hàm lấy footer
function get_footer(){
    $path = 'inc/footer.php';
    if(file_exists($path)){
        require $path;
    }else{
        echo 'Đường dẫn không tồn tại';
    }
}

// Hàm chuyển hướng
function redirect_to($path){
    if(file_exists($path)){
        header("location: $path");
    }else{
        echo " Đường dẫn không tồn tại";
    }
}
?>