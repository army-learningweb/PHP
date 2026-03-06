<?php

$num_order = $_POST['num_order'];
$price = $_POST['price'];
$total_price = $num_order * $price;

$data = [
    'num_order' => $num_order,
    'price' => $price,
    'total_price' => $total_price
];
// Xuất qua Ajax
echo json_encode($data);