<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="public/import/fontawsome/css/all.css">
    <link rel="stylesheet" href="public/css/index.css">
    <title>Active Success</title>
</head>

<body class="bg-dark">
    <div id="wrapper">
        <div class="box">
            <?php if(!empty($error)) echo $error['token'] ?>
            <a href="?mod=user&controller=index&action=login">Go to login...</a>
        </div>
    </div>
</body>

</html>