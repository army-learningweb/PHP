<?php
if (isset($_POST['btn-login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $error = [];
    
    check_username($username);
    check_password($password);

    if (empty($error)) {
       if(check_login($username,$password)){
            setcookie('user_login',$username,time()+3600,'/');
            redirect_to('home');
       }else{
            $error['user'] = 'Tài khoản không có trên hệ thống';
       }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="public/css/login.css">
    <title>Document</title>
</head>

<body>
    <div id="wrapper">
        <form action="" method="post" id="login-form">
            <h2>Login form</h2>
            <div class="input-group">
                <input type="text" name="username" id="username" placeholder=" ">
                <label for="username">Username</label>
                <?php check_error('username') ?>
            </div>
            <div class="input-group">
                <input type="password" name="password" id="password" placeholder=" ">
                <label for="password">Password</label>
                <?php check_error('password') ?>
            </div>
            <input type="checkbox" name="remember_me" id="remember_me"> Ghi nhớ đăng nhập
            <?php check_error('user') ?>
            <input type="submit" value="Login" name="btn-login" id="btn-login">
            <a href="#">Quên mật khẩu ?</a>
        </form>
    </div>
</body>

</html>