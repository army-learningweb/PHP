<?php

function reset_password($token)
{
    if (isset($_POST['btn-re-pass'])) {
        global $error,$str_success;
        $password = $_POST['password'];
        $re_password = $_POST['re-password'];

        $error = [];

        check_password($password);
        check_re_password($re_password, $password);

        if (empty($error)) {
            $md5_password = md5($password);
            db_update("tb_users","`password`='$md5_password'","`reset_pass_token` = '$token'");
            $str_success = "<p class='success'>Thay đổi mật khẩu thành công</p>";
        }
    }
}
