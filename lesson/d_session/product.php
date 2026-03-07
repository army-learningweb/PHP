<?php
session_start();

// Lấy giá trị của sesion
$_SESSION['username'] = 'DucVy';
header('location: home.php');