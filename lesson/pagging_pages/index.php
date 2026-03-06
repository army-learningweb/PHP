<?php
// data
require 'config/database.php';

// func
require 'lib/array.php';
require 'lib/database.php';
require 'lib/form-check.php';
require 'lib/redirect.php';
require 'lib/template.php';
require 'lib/pagging.php';


// connect
db_connect($database);

// navigation
$mod = isset($_GET['mod']) ? $_GET['mod'] : 'home';
$act = isset($_GET['act']) ? $_GET['act'] : 'main';
$path = "module/$mod/$act.php";
if(file_exists($path)) require $path;


?>