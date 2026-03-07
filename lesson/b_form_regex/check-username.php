<?php

if(isset($_POST['btn-login'])){
    $error = [];

    $username = $_POST['username'];

    if(empty($username)){
        $error['username'] = 'Không để trống tên đăng nhập';
    }else{
        if(strlen($username) < 6 || strlen($username) > 32){
            $error['username'] = 'Yêu cầu từ 6 đến 32 kí tự';
        }else{
            // Biểu thức chính quy
            $pattern = "/^[a-zA-Z0-9]{6,32}$/";
            // Hàm kiểm tra có có giống hay không
            if(!preg_match($pattern,$username)){
                $error['username'] = 'Không chứa các kí tự đặc biệt !@#$%$';
            }
        }
    }

    if(empty($error)){
        echo $username;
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
        <h1>Form check username</h1>
        <input type="text" name="username" placeholder="username" id="">
        <span> <?php echo empty($error['username'])? '' : $error['username'] ?> </span>
        <input type="submit" name="btn-login" value="login">
    </form>
</body>
</html>