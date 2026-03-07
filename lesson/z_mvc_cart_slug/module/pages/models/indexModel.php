<?php
function get_page_by_id($id){
    global $pages;
    if(array_key_exists($id,$pages)){
        return $pages[$id];
    }
}