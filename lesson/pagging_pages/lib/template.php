<?php

function get_header($version = ''){
    if(!empty($version)){
        $path = "inc/header_$version.php";
        require $path;
    }else{
        $path = 'inc/header.php';
        require $path;
    }
}

function get_footer(){
    $path = 'inc/footer.php';
    if(file_exists($path)) require $path;
}
