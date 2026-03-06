<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="public/import/fontawsome/css/all.css">
    <link rel="stylesheet" href="public/css/index.css">
    <title>Retrieve</title>
</head>

<body class="bg-dark">
    <div id="wrapper">
        <form action="#" method="post" id="login">
            <h1>Retrieve password</h1>
            <div class="input-group">
                <input type="text" name="email" id="email" placeholder=" ">
                <label for="password">Email</label>
                <?php check_error('email') ?>
            </div>
            <?php if(!empty($str_success)) echo $str_success ?>
            <button type="submit" class="btn-retrieve" name="btn-retrieve">Send to email</button>
            <a href="?mod=user&controller=index&action=login">Go to login</a>
            &puncsp;&puncsp;&puncsp;&puncsp;
            &puncsp;&puncsp;&puncsp;&puncsp;
            &puncsp;&puncsp;&puncsp;&puncsp;
            &puncsp;&puncsp;&puncsp;&puncsp;
            &puncsp;&puncsp;&puncsp;&puncsp;
            &puncsp;&puncsp;&puncsp;&puncsp;
            &puncsp;&puncsp;&puncsp;&puncsp;
            &puncsp;&puncsp;&puncsp;&puncsp;&puncsp;
            <a href="?mod=user&controller=index&action=register">Register</a>
        </form>
    </div>
</body>

</html>