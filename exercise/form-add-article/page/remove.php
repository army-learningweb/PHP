<?php
session_start();
unset($_SESSION['articles']);
header('location: ?page=article');

?>