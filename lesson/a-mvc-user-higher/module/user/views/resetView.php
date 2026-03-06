<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="public/import/fontawsome/css/all.css">
    <link rel="stylesheet" href="public/css/index.css">
    <title>Reset password</title>
</head>

<body class="bg-dark">
    <div id="wrapper">
        <form action="#" method="post" id="login">
            <h1>Reset Password</h1>
            <div class="input-group">
                <input type="password" name="password" id="password" placeholder=" ">
                <label for="password">Password</label>
                <?php check_error('password') ?>
            </div>
             <div class="input-group">
                <input type="password" name="re-password" id="re-password" placeholder=" ">
                <label for="re-password">Re Password</label>
                <?php check_error('re_password') ?>
            </div>
            <?php if(!empty($str_success)) echo $str_success ?>
            <button type="submit" class="btn-re-pass" name="btn-re-pass">Reset pasword</button>
            <a href="?mod=user&controller=index&action=login">Go to login</a>
            &puncsp;&puncsp;&puncsp;&puncsp;
            &puncsp;&puncsp;&puncsp;&puncsp;
            &puncsp;&puncsp;&puncsp;&puncsp;
            &puncsp;&puncsp;&puncsp;&puncsp;
            &puncsp;&puncsp;&puncsp;&puncsp;
            &puncsp;&puncsp;&puncsp;&puncsp;
            &puncsp;&puncsp;&puncsp;&puncsp;
            &puncsp;&puncsp;&puncsp;&puncsp;&puncsp;&puncsp;
            <a href="?mod=user&controller=index&action=register">Register</a>
        </form>
    </div>
</body>

</html>