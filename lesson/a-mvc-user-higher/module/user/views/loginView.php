<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="public/import/fontawsome/css/all.css">
    <link rel="stylesheet" href="public/css/index.css">
    <title>Login</title>
</head>

<body class="bg-dark">
    <div id="wrapper">
        <form action="#" method="post" id="login">
            <h1>Login form</h1>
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
            <?php  check_error('user'); ?>
            <button type="submit" class="btn-login" name="btn-login">Login</button>
            <a href="?mod=user&controller=index&action=retrieve">Forgot your password ?</a>
            &puncsp;&puncsp;&puncsp;&puncsp;
            &puncsp;&puncsp;&puncsp;&puncsp;
            &puncsp;&puncsp;&puncsp;
            <a href="?mod=user&controller=index&action=register">Register</a>
        </form>
    </div>
</body>

</html>