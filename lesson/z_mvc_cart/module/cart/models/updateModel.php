<?php
$id = $_POST['id'];
$num_order = $_POST['num_order'];

$_SESSION['cart']['buy'][$id]['quantity'] = $num_order;
$_SESSION['cart']['buy'][$id]['sub_price'] = $_SESSION['cart']['buy'][$id]['price'] * $_SESSION['cart']['buy'][$id]['quantity'];

update_cart();

$total_price = $_SESSION['cart']['total']['total_price'];
$total_quantity = $_SESSION['cart']['total']['total_quantity'];
$sub_price = $_SESSION['cart']['buy'][$id]['sub_price'];
$data = [
    'total_price' => currency_format($total_price),
    'total_quantity' => $total_quantity,
    'sub_price' => currency_format($sub_price)
];

echo json_encode($data);
