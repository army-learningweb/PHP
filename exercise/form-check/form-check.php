<?php
require 'lib/form-check-func.php';
if(isset($_POST['btn-register'])){

    $error = [];
    $fullname = $_POST['fullname'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $phone_num = $_POST['phone_num'];

    check_fullname($fullname);
    check_username($username);
    check_password($password);
    check_phone_num($phone_num);

    // if(!empty($error)){
    //     show_array($error);
    // }else{
    //     echo $fullname."<br>";
    //     echo $username."<br>";
    //     echo $password."<br>";
    //     echo $phone_num."<br>";
    // }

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
        p{
            color: red;
        }
    </style>
    <form action="" method="post">
        <h1>Register form check</h1>
        <input type="text" name="fullname" placeholder="fullname" id="">
        <?php check_error('fullname') ?>
        <input type="text" name="username" placeholder="username" id="">
        <?php check_error('username') ?>
        <input type="password" name="password" placeholder="password" id="">
        <?php check_error('password') ?>
        <input type="number" name="phone_num" placeholder="phone_num" id="">
        <?php check_error('phone_num') ?>
        <input type="submit" name="btn-register" value="Register">
    </form>
</body>
</html>