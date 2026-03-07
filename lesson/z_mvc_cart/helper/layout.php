<?php

function get_header(){
    $path = "layout/header.php";
    if(file_exists($path)) require $path;
}

function get_footer(){
    $path = "layout/footer.php";
    if(file_exists($path)) require $path;
}

function get_sidebar(){
    $path = "layout/sidebar.php";
    if(file_exists($path)) require $path;
}