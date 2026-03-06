<?php
function get_total_price(){
    echo currency_format($_SESSION['cart']['total']['total_price']);
}

function get_total_quantity(){
    if(!empty($_SESSION['cart']['total'])){
        echo $_SESSION['cart']['total']['total_quantity'];
    }
}