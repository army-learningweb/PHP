<?php

session_start();
unset($_SESSION['cart']);
update_cart();
redirect_to('cart','show_cart');
