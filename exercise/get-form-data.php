<?php
// láy dữ liệu form đăng nhập gồm: tên đăng nhập, mật khẩu
if(isset($_POST['btn-login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    echo " $username -- $password";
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
    <form action="" method="post">
        <h1>Login form</h1>
        <input type="text" name="username" id="" placeholder="username"><br><br>
        <input type="password" name="password" id="" placeholder="password"><br><br>
        <input type="submit" value="login" name="btn-login">
    </form>
</body>
</html>