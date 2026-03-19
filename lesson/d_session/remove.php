<?php
// bật session
session_start();

// Xóa session với unset
unset($_SESSION['username']);

// Chuyển hướng
header('location: home.php');
