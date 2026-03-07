<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="public/import/fontawsome/css/all.css">
    <link rel="stylesheet" href="public/css/index.css">
    <title>Register</title>
</head>

<body class="bg-dark">
    <div id="wrapper">
        <form action="#" method="post" id="register">
            <h1>Register form</h1>
            <div class="input-group">
                <input type="text" name="fullname" id="fullname" placeholder=" ">
                <label for="fullname">Fullname</label>
                <?php check_error('fullname') ?>
            </div>
            <div class="input-group">
                <input type="text" name="email" id="email" placeholder=" ">
                <label for="email">Email</label>
                <?php check_error('email') ?>
            </div>
            <div class="input-group">
                <input type="text" name="username" id="username" placeholder=" ">
                <label for="username">Username</label>
                <?php check_error('username') ?>
            </div>
            <div class="input-group">
                <input type="password" name="password" id="password" placeholder=" ">
                <label for="password">Password</label>
                <?php check_error('password') ?>
            </div>
            <?php
                if(empty($error)){
                    echo $str_success;
                }else{
                    echo check_error('user');
                }
            ?>
            <button type="submit" class="btn-register" name="btn-register">Register</button>
            <a href="?mod=user&controller=index&action=login" style="display: inline-block; width:100%; text-align:center">Go to Login...</a>
        </form>
    </div>
</body>

</html>