<?php

if (isset($_POST['btn-login'])) {

    // phất cờ
    $error = [];

    // hạ cờ
    if (empty($_POST['username'])) {
        $error['username'] = 'Không để trống tên đăng nhập';
    } else {
        $username = $_POST['username'];
    }

    if (empty($_POST['password'])) {
        $error['password'] = 'Không để trống mật khẩu';
    } else {
        $password = $_POST['password'];
    }

    // kết luận
    if (empty($error)) {
        echo "$username - $password";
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
        input[type] {
            display: block;
            margin-bottom: 8px;
        }

        p {
            color: red;
        }
    </style>
    <form action="" method="post">
        <h1>Check input</h1>
        <input type="text" name="username" id="" placeholder="username">
        <p><?php echo !empty($error['username']) ? $error['username'] : ''; ?></p>
        <input type="password" name="password" id="" placeholder="password">
        <p><?php echo !empty($error['password']) ? $error['password'] : ''; ?></p>
        <input type="submit" value="login" name="btn-login">
    </form>
</body>

</html>