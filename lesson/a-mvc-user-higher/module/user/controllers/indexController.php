<?php
function construct() {
    load_model('expired');
    expired_delete_user();
}

function indexAction() {}

// Đăng ký tài khoản
function registerAction() {
    load_model('register');
    global $str_success;
    $data['str_success'] = $str_success;
    load_view('register',$data);
}

// Đăng nhập
function loginAction() {
    load_model('login');
    load_view('login');
}

// Kích hoạt tài khoản
function activeAction() {
    load_model('active');
    global $error;
    $token = isset($_GET['token']) ? $_GET['token'] : '';
    check_and_active($token);
    $data['error'] = $error;
    load_view('active',$data);
}

// Lấy lại mật khẩu
function retrieveAction(){
    load_model('retrieve');
    global $str_success;
    $data['str_success'] = $str_success;
    load_view('retrieve',$data);
}


function resetAction(){
    if(empty($_SESSION['user'])) header("location: ?mod=user&controller=index&action=login");
    load_model('reset');
    $token = isset($_GET['token']) ? $_GET['token'] : '';
    reset_password($token);
    global $str_success;
    $data['str_success'] = $str_success;
    load_view('reset',$data);
}
