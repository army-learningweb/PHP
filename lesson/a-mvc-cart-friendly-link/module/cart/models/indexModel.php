<?php
function get_prod_by_id($id)
{
    global $products;
    if (array_key_exists($id, $products)) {
        return $products[$id];
    }
    return null;
}

function add_to_cart($prod)
{
    if (!empty($_SESSION['cart']['buy']) && isset($_SESSION['cart']['buy'][$prod['id']])) {
        $_SESSION['cart']['buy'][$prod['id']]['quantity'] += 1;
        $_SESSION['cart']['buy'][$prod['id']]['sub_price'] =  $_SESSION['cart']['buy'][$prod['id']]['price'] * $_SESSION['cart']['buy'][$prod['id']]['quantity'];
    } else {
        $_SESSION['cart']['buy'][$prod['id']] = [
            'id' => $prod['id'],
            'code' => $prod['code'],
            'img' => $prod['img'],
            'name' => $prod['name'],
            'price' => $prod['price'],
            'quantity' => 1,
            'sub_price' => $prod['price']
        ];
    }
}

function update_cart()
{
    $total_quantity = 0;
    $total_price = 0;

    if (!empty($_SESSION['cart']['buy'])) {
        foreach ($_SESSION['cart']['buy'] as $item) {
            $total_quantity += $item['quantity'];
            $total_price += $item['sub_price'];
        }
    }
    $_SESSION['cart']['total'] = [
        'total_quantity' => $total_quantity,
        'total_price' => $total_price
    ];
}
