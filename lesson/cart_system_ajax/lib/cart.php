<?php

function add_to_cart($id)
{
    $prod_info = get_prod_detail_id($id);

    if (isset($_SESSION['cart']['prod'][$id])) {
        $_SESSION['cart']['prod'][$id]['quantity'] += 1;
        $_SESSION['cart']['prod'][$id]['sub_price'] = $_SESSION['cart']['prod'][$id]['price'] * $_SESSION['cart']['prod'][$id]['quantity'];
    } else {
        $_SESSION['cart']['prod'][$id] = [
            'id' => $prod_info['id'],
            'code' => $prod_info['code'],
            'img' => $prod_info['img'],
            'name' => $prod_info['name'],
            'price' => $prod_info['price'],
            'quantity' => 1,
            'sub_price' => $prod_info['price'],
            'url_detail' => $prod_info['url_detail'],
            'url_remove' => $prod_info['url_remove']
        ];
    }
}

function update_cart()
{
    $prod_total = 0;
    $total_price = 0;

    foreach($_SESSION['cart']['prod'] as $item){
        $prod_total += $item['quantity'];
        $total_price += $item['sub_price'];
    }

    $_SESSION['cart']['total'] = [
        'prod_total' => $prod_total,
        'total_price' => $total_price
    ];
}

function get_total_price(){
    if(!empty($_SESSION['cart']['total'])) return $_SESSION['cart']['total']['total_price'];
}

function get_total_quantity(){
    if(!empty($_SESSION['cart']['total'])) return $_SESSION['cart']['total']['prod_total'];
}

function get_checkout_info(){
    if(isset($_SESSION['cart']['prod'])) return $_SESSION['cart']['prod'];
}
