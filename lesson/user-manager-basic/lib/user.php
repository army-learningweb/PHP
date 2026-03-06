<?php

function get_status() {
    if(isset($_SESSION['status'])){
        return $_SESSION['status'];
    }
    return false;
}

function get_fullname_from_user(){
    global $users;
    foreach($users as $item){
        if(isset($_COOKIE['user_login']) && $_COOKIE['user_login'] == $item['username'] ){
            return $item['fullname'];
        }
    }
    return false;
}
