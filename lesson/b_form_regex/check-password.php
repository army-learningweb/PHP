<?php

if(isset($_POST['btn-login'])){
    $error = [];

    $password = $_POST['password'];

    if(empty($password)){
        $error['password'] = 'Không để trống mật khẩu';
    }else{
        if(strlen($password) < 6 || strlen($password) > 32){
            $error['password'] = 'Yêu cầu từ 6 đến 32 kí tự';
        }else{

            // Biểu thức chính quy
            $pattern = "/^[A-Z]{1}([a-zA-Z0-9!@#$%^&*]){5,31}$/";
            // Hàm kiểm tra có có giống hay không
            if(!preg_match($pattern,$password)){
                $error['password'] = 'Chữ cái đầu viết hoa, không bao gồm kí tự () và chữ cái có dấu';
            }
        }
    }

    if(empty($error)){
        echo $password;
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
            margin-bottom: 8px;
        }
        span{
            display: inline-block;
            color: red;
            margin-bottom: 5px;
        }
    </style>
    <form action="" method="post">
        <h1>Form check password</h1>
        <input type="password" name="password" placeholder="password" id="">
        <span> <?php echo empty($error['password'])? '' : $error['password'] ?> </span>
        <input type="submit" name="btn-login" value="login">
    </form>
</body>
</html>