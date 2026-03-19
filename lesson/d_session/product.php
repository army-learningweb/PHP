<?php
// bật session
session_start();

// Khởi tạo một session
$_SESSION['username'] = 'DucVy';

// Chuyển hướng
header('location: home.php');