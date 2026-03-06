<?php
session_start();
$id = $_GET['id'];
unset($_SESSION['cart']['prod'][$id]);
update_cart();
redirect_to('cart','show_cart');