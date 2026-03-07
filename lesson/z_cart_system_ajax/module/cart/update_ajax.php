<?php
$id = $_POST['id'];
$num_order = $_POST['num_order'];

$_SESSION['cart']['prod'][$id]['quantity'] = $num_order;
$_SESSION['cart']['prod'][$id]['sub_price'] = $num_order * $_SESSION['cart']['prod'][$id]['price'];
update_cart();


$sub_price = $_SESSION['cart']['prod'][$id]['sub_price'];
$total_price = $_SESSION['cart']['total']['total_price'];
$total_quantity = $_SESSION['cart']['total']['prod_total'];
$data = [
    'total_quantity' => $total_quantity,
    'total_price' => currency_format($total_price),
    'sub_price' => currency_format($sub_price)
];

echo json_encode($data);