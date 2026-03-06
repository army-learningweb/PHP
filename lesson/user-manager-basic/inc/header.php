<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="public/css/index.css">
    <title>Document</title>
</head>

<body>
    <div id="wrapper">
        <div id="header">
            <div class="box">
                <div class="logo">LOGO</div>
                <ul id="main-menu">
                    <li><a href="?page=home">Home</a></li>
                    <li><a href="?page=login">Login</a></li>
                    <li><a href="?page=news">News</a></li>
                </ul>
            </div>
            <p>Xin chào <span> <?php echo get_fullname_from_user() ?> </span><a href="?page=logout" style="color:red" id="log-out">Đăng xuất</a></p>
        </div>