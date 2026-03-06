<?php

function show_array($array)
{
    if (!empty($array)) {
        echo "<pre>";
        print_r($array);
        echo "</pre>";
    }
}

function check_error($feild)
{
    global $error;
    if(isset($error[$feild])) echo "<p> $error[$feild] </p>";
}

function check_fullname($fullname)
{
    global $error;
    if (empty($fullname)) {
        $error['fullname'] = '*Không để trống tên';
    } else {
        if (strlen($fullname) < 6 || strlen($fullname) > 50) {
            $error['fullname'] = '*Ít nhất từ 6 đến 50 kí tự';
        } else {
            $pattern = "/^[\p{L}\s]{6,32}$/u";
            if (!preg_match($pattern, $fullname)) {
                $error['fullname'] = '*Chứa kí tự không hợp lệ !@#$%^&*()';
            }
        }
    }
}

function check_username($username)
{
    global $error;
    if (empty($username)) {
        $error['username'] = '*Không để trống tên đăng nhập';
    } else {
        if (strlen($username) < 6 || strlen($username) > 32) {
            $error['username'] = '*Ít nhất từ 6 đến 32 kí tự';
        } else {
            $pattern = "/^[a-zA-Z0-9]{6,32}$/";
            if (!preg_match($pattern, $username)) {
                $error['username'] = '*Chứa kí tự không hợp lệ !@#$%^&*()';
            }
        }
    }
}

function check_password($password)
{
    global $error;
    if (empty($password)) {
        $error['password'] = '*Không để trống mật khẩu';
    } else {
        if (strlen($password) < 6 || strlen($password) > 32) {
            $error['password'] = '*Ít nhất từ 6 đến 32 kí tự';
        } else {
            $pattern = "/^[A-Z]{1}([a-zA-Z0-9!@#$%^&*_-]){6,32}$/";
            if (!preg_match($pattern, $password)) {
                $error['password'] = '*Chữ cái đầu viết hoa hoặc có chứa kí tự không hợp lệ ()';
            }
        }
    }
}

function check_phone_num($phone_num)
{
    global $error;
    if (empty($phone_num)) {
        $error['phone_num'] = '*Không để trống số điện thoại';
    } else {
        if (strlen($phone_num) < 10) {
            $error['phone_num'] = '*Số điện thoại gồm 10 số';
        } else {
            $pattern = "/^[0]{1}([0-9]){9}$/";
            if (!preg_match($pattern, $phone_num)) {
                $error['phone_num'] = '*Số điện thoại không hợp lệ';
            }
        }
    }
}
