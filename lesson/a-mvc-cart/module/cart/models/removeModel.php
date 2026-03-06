<?php
$id = $_GET['id'];
if (isset($_SESSION['cart']['buy'][$id])) {
    unset($_SESSION['cart']['buy'][$id]);
    update_cart();
}
header("Location: ?mod=cart&controller=index");
