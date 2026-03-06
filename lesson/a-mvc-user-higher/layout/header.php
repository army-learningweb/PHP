<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="public/import/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="public/import/fontawsome/css/all.css">
    <script src="public/import/bootstrap/js/bootstrap.min.js"></script>
    <title>Home</title>
</head>

<body>
    <div id="wrapper">
        <div id="header">
            <nav class="navbar navbar-expand-lg p-3" style="background-color: black;">
                <div class="container">
                    <div class="navbar-brand fw-bold fs-4" style="color:#00A83F">LOGO</div>
                    <div class="collapse navbar-collapse">
                        <ul class="navbar-nav">
                            <li class="nav-item">
                                <a href="#" class="nav-link text-white">Home</a>
                            </li>
                        </ul>
                    </div>
                    <form action="#" class="d-flex align-items-center">
                        <?php
                            if(isset($_SESSION['user'])){
                                echo "
                                    <i class='text-white me-3'> Xin chào <b> {$_SESSION['user']['fullname']} </b></i>
                                    <a href='?mod=home&controller=index&action=logout' class='btn px-4 py-2' style='background-color:#00A83F;'>Đăng xuất</a>
                                ";
                            }else{
                                echo "
                                    <a href='?mod=user&controller=index&action=login' class='btn text-white'>Login</a>
                                    <a href='?mod=user&controller=index&action=register' class='btn px-4 py-2' style='background-color:#00A83F;'>Register</a>
                                ";
                            }

                        ?>
                        

                    </form>
                </div>
            </nav>
        </div>