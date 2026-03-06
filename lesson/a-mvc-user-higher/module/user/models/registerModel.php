<?php

if (isset($_POST['btn-register'])) {
    global $error, $str_success, $username, $password, $fullname, $email;
    $username = $_POST['username'];
    $password = $_POST['password'];
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];

    $error = [];

    check_username($username);
    check_password($password);
    check_email($email);
    check_fullname($fullname);

    $users = db_fetch_array("SELECT * FROM `tb_users`");
    foreach ($users as $user) {
        if ($username == $user['username'] || $email == $user['email']) {
            $error['user'] = "Tài khoản đã tồn tại trên hệ thống";
        }
    }

    if (empty($error)) {
        $token = md5($username);
        $reg_date = time();
        $new_user = [
            'username' => $username,
            'password' => md5($password),
            'email' => $email,
            'fullname' => $fullname,
            'reg_date' => $reg_date,
            'active_token' => $token
        ];
        db_insert("tb_users", $new_user);
        $link_active = base_url("?mod=user&controller=index&action=active&token=$token");
        $content = "
        <p>Xác thực tài khoản của bạn</p>
        <p>Vui lòng bấm vào link sau <a href='$link_active'>$link_active</a></p>
        <p>Nếu không phải là bạn vui lòng bỏ qua tin nhắn này</p>
        ";
        send_mail($email,"Gửi từ khóa học PHPMaster",$content);
        $str_success = "<p class='success'>Đăng ký thành công hãy kiểm tra Email để xác thực tài khoản</p>";
    }
}
