<?php
function get_prod_detail_by_id($id){
    global $products;
    if(array_key_exists($id,$products)){
        return $products[$id];
    }
}