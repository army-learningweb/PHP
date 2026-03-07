<?php
if (isset($_SESSION['cart'])) {
    unset($_SESSION['cart']);
    update_cart();
}
header("Location: ?mod=cart&controller=index");
