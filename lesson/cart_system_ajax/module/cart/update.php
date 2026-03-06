<?php
$qty = $_POST['qty'];
foreach($qty as $key => $item){
    $_SESSION['cart']['prod'][$key]['quantity'] = $item;
    $_SESSION['cart']['prod'][$key]['sub_price'] = $_SESSION['cart']['prod'][$key]['price'] * $item;
}
update_cart();
redirect_to('cart','show_cart');
// show_array($qty);
// show_array($_SESSION['cart']);


