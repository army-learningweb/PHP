<?php
if(isset($_COOKIE['admin'])){
    header('location: admin.php');
};

if(isset($_POST['btn-login'])){
    $admin_info = [
        'username' => 'admin',
        'password' => 'admin!@#'
    ];

    $username = $_POST['username'];
    $password = $_POST['password'];
    $remember_me = isset($_POST['remember_me']) ? $_POST['remember_me'] : '' ;

    if($username == $admin_info['username'] && $password == $admin_info['password']){
        header('location: admin.php');
    }else{
        echo "Tài khoản không tồn tại trên hệ thống !";
    }

    if(!empty($remember_me)){
        setcookie('admin',true,time()+3600,'/');
    }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <style>
        input{
            display: block;
            margin-bottom: 10px;
        }
        input:nth-of-type(3){
            display: inline;
        }
    </style>
    <form action="" method="post">
        <h1>Login form</h1>
        <input type="text" name="username" id="#" placeholder="username">
        <input type="password" name="password" id="#" placeholder="password">
        <input type="checkbox" name="remember_me" id="remember_me">
        <label for="remember_me">Ghi nhớ đăng nhập</label>
        <input type="submit" name="btn-login" value="login">
    </form>
</body>
</html>