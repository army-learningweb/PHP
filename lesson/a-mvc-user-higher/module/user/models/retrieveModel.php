<?php
if (isset($_POST['btn-retrieve'])) {
    global $error, $str_success;
    $email = $_POST['email'];
    $error = [];
    check_email($email);

    if (empty($error)) {
        $user = db_fetch_row("SELECT * FROM `tb_users` WHERE `email` = '$email'");
        if (!$user) {
            $error['email'] = " Email không tồn tại trên hệ thống";
        } else {
            $email_token = md5($email . time());
            db_update("tb_users", "`reset_pass_token` = '$email_token'", "`email` = '$email'");
            $str_success = "<p class='success'>Gửi mã thành công hãy kiểm tra email của bạn để lấy lại mật khẩu</p>";
            $link_active = base_url("?mod=user&controller=index&action=reset&token=$email_token");
            $content = "
            <p>Lấy lại mật khẩu từ hệ thống USER MANAGER HIGHER</p>
            <p>Vui lòng bấm vào link sau <a href='$link_active'>$link_active</a></p>
            <p>Nếu không phải là bạn vui lòng bỏ qua tin nhắn này</p>
            ";
            send_mail($email, "Gửi từ khóa học PHP MASTER", $content);
        }
    }
}
