<?php
session_start();

// Xóa session với unset
unset($_SESSION['username']);

// ---------------------
header('location: home.php');
