<?php
if (isset($_POST['btn-login'])) {
    global $error;

    $username = $_POST['username'];
    $password = $_POST['password'];

    $error = [];

    check_username($username);
    check_password($password);

    if (empty($error)) {
        $md5_password = md5($password);
        $user = db_fetch_row("SELECT * FROM `tb_users` WHERE `username` = '$username' AND `password` = '$md5_password'");
        if (!$user) {
            $error['user'] = "Tài khoản không tồn tại trên hệ thống";
        } else {
            if ($user['is_active'] == 0) {
                $error['user'] = "Tài khoản của bạn chưa được kích hoạt, vui lòng kiểm tra email";
            } else {
                $_SESSION['user'] = [
                    'username' => $username,
                    'is_login' => true,
                    'fullname' => $user['fullname']
                ];
                header('location: ?mod=home&controller=index');
            }
        }
    }
}
