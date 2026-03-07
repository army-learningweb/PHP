<?php

// Liên trữ phiên làm việc với session
session_start();

if(isset($_SESSION['username'])){
    echo "<pre>";
    print_r($_SESSION['username']);
    echo "</pre>";
}else{
    echo " Chưa có session nào";
}

echo "<br>";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <a href="product.php">Get Session</a>
    <a href="remove.php">Remove Session</a>
</body>
</html>