<?php

function get_name_cat_id($cat_id){
    global $products_cat;
    if(array_key_exists($cat_id,$products_cat)){
        return $products_cat[$cat_id];
    }
}

function get_prod_by_cat_id($cat_id){
    global $products;
    $prods_by_cat = [];
    foreach($products as $item){
        if($cat_id == $item['cat_id']){
            $item['url_details'] = "?mod=product&act=details&id={$item['id']}";
            $prods_by_cat[]=$item;
        }
    }
    return $prods_by_cat;
}

function get_prod_detail_id($id){
    global $products;
    if(array_key_exists($id,$products)){
        $products[$id]['url_add_cart'] = "?mod=cart&act=add&id=$id";
        $products[$id]['url_detail'] = "?mod=product&act=details&id=$id";
        $products[$id]['url_remove'] = "?mod=cart&act=remove&id=$id";
        return $products[$id];
    }
}