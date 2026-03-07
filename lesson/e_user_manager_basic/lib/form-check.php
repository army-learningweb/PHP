<?php

function check_error($feild)
{
    global $error;
    if (isset($error[$feild])) echo "<p> $error[$feild] </p>";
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
            $pattern = "/^[a-zA-Z0-9!@#$%^&*_-]{6,32}$/";
            if (!preg_match($pattern, $password)) {
                $error['password'] = '*Chữ cái đầu viết hoa hoặc có chứa kí tự không hợp lệ ()';
            }
        }
    }
}

function check_login($username, $password)
{
    global $users;
    foreach ($users as $item) {
        if ($username == $item['username'] && md5($password) == $item['password']) {
            return true;
        }
    }
    return false;
}
