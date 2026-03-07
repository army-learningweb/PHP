<?php

$id = $_GET['id'];
add_to_cart($id);
update_cart();
redirect_to('cart','show_cart');

?>