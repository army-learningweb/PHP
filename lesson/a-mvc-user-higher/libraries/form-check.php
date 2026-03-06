<?php
function check_error($feild)
{
    global $error;
    if (isset($error[$feild])) echo "<p class='text-danger m-0'> $error[$feild] </p>";
}

function get_value($feild){
    global $$feild;
    if(isset($$feild)) return $$feild;
}

function check_fullname($fullname)
{
    global $error;
    if (empty($fullname)) {
        $error['fullname'] = '*Không để trống tên';
    } else {
        if (strlen($fullname) < 6 || strlen($fullname) > 100) {
            $error['fullname'] = '*Ít nhất từ 6 kí tự';
        } else {
            $pattern = "/^[\p{L}\s]{6,100}$/u";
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
            $pattern = "/^[a-zA-Z0-9!@#$%^&*_-]{6,32}$/";
            if (!preg_match($pattern, $password)) {
                $error['password'] = '*Chứa kí tự không hợp lệ ()';
            }
        }
    }
}

function check_re_password($re_password,$password)
{
    global $error;
    if (empty($re_password)) {
        $error['re_password'] = '*Không được để trống';
    } else {
        if (strlen($re_password) < 6 || strlen($re_password) > 32) {
            $error['re_password'] = '*Ít nhất từ 6 đến 32 kí tự';
        } else {
            $pattern = "/^[a-zA-Z0-9!@#$%^&*_-]{6,32}$/";
            if (!preg_match($pattern, $re_password)) {
                $error['re_password'] = '*Chứa kí tự không hợp lệ ()';
            }else{
                if($re_password != $password){
                    $error['re_password'] = "*Xác nhận lại mật khẩu không đúng";
                }
            }
        }
    }
}

function check_email($email)
{
    global $error;
    if (empty($email)) {
        $error['email'] = '*Không để trống email';
    } else {
        $pattern = "/^[a-zA-Z0-9._]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/";
        if (!preg_match($pattern, $email)) {
            $error['email'] = '*Email không hợp lệ';
        }
    }
}

function check_gender($gender){
    global $error;
    if(empty($gender)){
        $error['gender'] = 'Chưa chọn giới tính';
    }
}

