<?php
defined('APPPATH') or exit('Không được quyền truy cập');

// require Config folder file
require CONFIGPATH . DIRECTORY_SEPARATOR . 'config.php';
require CONFIGPATH . DIRECTORY_SEPARATOR . 'autoload.php';

// require Core folder file
require COREPATH.DIRECTORY_SEPARATOR."base.php";

if(is_array($autoload)){
    foreach($autoload as $folder => $file){
        if(!empty($file)){
            foreach($file as $name){
                load($folder,$name);
            }
        }
    }
}
require 'data/pages.php';
require 'data/products.php';
session_start();
// unset($_SESSION['cart']); 
require COREPATH.DIRECTORY_SEPARATOR."router.php";