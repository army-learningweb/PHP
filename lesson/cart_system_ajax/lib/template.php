<?php

function get_header(){
    $path = "inc/header.php";
    if(file_exists($path)) require $path;
}

function get_footer(){
    $path = "inc/footer.php";
    if(file_exists($path)) require $path;
}

function get_sidebar(){
    $path = "inc/sidebar.php";
    if(file_exists($path)) require $path;
}