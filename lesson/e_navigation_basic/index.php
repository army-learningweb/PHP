<?php
require './lib/layouts.php';
get_header();

$page = isset($_GET['page']) ? $_GET['page'] : 'home';
$path = "./pages/{$page}.php";

if(file_exists($path)) require $path;

get_footer();
?>