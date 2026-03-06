<?php

// Xuất nội dung được lưu trữ trong 3 biến fullname,username,mail lên html
$fullname = 'Lưu Đức Vỹ';
$username = 'luuvy15899';
$email = 'luuvy15899@gmail.com';

?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <p>Họ tên <b><?php echo $fullname ?></b> </p>
    <p>Username <b><?php echo $username ?></b> </p>
    <p>Email <b><?php echo $email ?></b> </p>
</body>

</html>