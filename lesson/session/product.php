<?php

session_start();
$_SESSION['username'] = 'DucVy';
header('location: home.php');