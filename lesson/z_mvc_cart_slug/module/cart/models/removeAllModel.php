<?php
if (isset($_SESSION['cart'])) {
    unset($_SESSION['cart']);
    update_cart();
}
header("Location: cart/gio-hang.html");
