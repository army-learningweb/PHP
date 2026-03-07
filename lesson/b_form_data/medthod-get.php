<?php

// Nhận dữ liệu với phương thức GET
$username = $_GET['username'];
echo $username;

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <!-- Phương thức GET -->
    <form action="" method="get">
        <h1>Login form</h1>
        <input type="text" name="username" id="" placeholder="username"> <br> <br>
        <input type="submit" value="login" name="btn-login">
    </form>
</body>

</html>