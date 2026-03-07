<?php
function get_prod_by_cat_id($id){
    global $products;
    $prod = [];
    foreach($products as $item){
        if($id == $item['cat_id']){
            $prod[] = $item;
        }
    }
    return $prod;
}

function get_prod_cat_name($id){
    global $products_cat;
    if(array_key_exists($id,$products_cat)){
        return $products_cat[$id];
    }
}