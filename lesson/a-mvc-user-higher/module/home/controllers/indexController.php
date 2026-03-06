<?php
function construct() {
    
}

function indexAction() {
    load_view('index');
}

function logoutAction(){
    unset($_SESSION['user']);
    header('location: ?mod=user&controller=index&action=login');
}